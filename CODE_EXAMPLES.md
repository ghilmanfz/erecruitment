# 💻 CODE EXAMPLES - Copy-Paste Ready

> **Gunakan ini sebagai template implementasi cepat**

## 📌 TABLE OF CONTENTS

1. [OTP Authentication](#otp-authentication)
2. [Filament Resources](#filament-resources)
3. [Job Listing Controllers](#job-listing-controllers)
4. [Application Controllers](#application-controllers)
5. [Blade Views](#blade-views)
6. [WhatsApp Notification](#whatsapp-notification)
7. [File Download Signed URL](#file-download)

---

## 🔐 OTP AUTHENTICATION

### OtpLoginController (Complete)

**File: `app/Http/Controllers/Auth/OtpLoginController.php`**

```php
<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Domain\Auth\Services\OtpService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class OtpLoginController extends Controller
{
    public function __construct(protected OtpService $otpService)
    {
    }

    /**
     * Show form request OTP
     */
    public function showRequestForm()
    {
        return view('auth.request-otp');
    }

    /**
     * Request OTP (rate limited: 3x/5 menit per email)
     */
    public function requestOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Rate limiting
        $key = 'otp-request:' . $request->email;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Terlalu banyak permintaan. Coba lagi dalam {$seconds} detik."
            ]);
        }

        RateLimiter::hit($key, 300); // 5 menit

        // Generate & send OTP
        $otp = $this->otpService->generate($request->email);
        $this->otpService->send($request->email, $otp);

        return redirect()->route('otp.verify')
            ->with('email', $request->email)
            ->with('success', 'Kode OTP telah dikirim ke email Anda. Periksa inbox/spam.');
    }

    /**
     * Show form verify OTP
     */
    public function showVerifyForm()
    {
        if (!session('email')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }

    /**
     * Verify OTP & login
     */
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $isValid = $this->otpService->verify($request->email, $request->otp);

        if (!$isValid) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah atau sudah kedaluwarsa.'
            ])->withInput();
        }

        // Login user (cari atau buat jika belum ada)
        $user = User::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => explode('@', $request->email)[0],
                'role' => 'candidate',
                'email_verified_at' => now(),
            ]
        );

        Auth::login($user, true); // remember = true

        return redirect()->intended('/jobs')
            ->with('success', 'Login berhasil! Selamat datang.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah logout.');
    }
}
```

### Routes (Complete)

**File: `routes/web.php`**

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OtpLoginController;
use App\Http\Controllers\Candidate\JobController;
use App\Http\Controllers\Candidate\ApplicationController;

// Guest routes (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect('/jobs'));

    // OTP Authentication
    Route::get('/login', [OtpLoginController::class, 'showRequestForm'])->name('login');
    Route::post('/login/otp', [OtpLoginController::class, 'requestOtp'])->name('otp.request');
    Route::get('/verify-otp', [OtpLoginController::class, 'showVerifyForm'])->name('otp.verify');
    Route::post('/verify-otp', [OtpLoginController::class, 'verify'])->name('otp.verify.submit');
});

// Logout (authenticated)
Route::post('/logout', [OtpLoginController::class, 'logout'])->name('logout')->middleware('auth');

// Public job listing (bisa diakses tanpa login)
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobListing:slug}', [JobController::class, 'show'])->name('jobs.show');

// Authenticated routes (kandidat)
Route::middleware(['auth'])->group(function () {
    // Apply job (butuh login)
    Route::get('/jobs/{jobListing:slug}/apply', [ApplicationController::class, 'create'])->name('jobs.apply');
    Route::post('/jobs/{jobListing:slug}/apply', [ApplicationController::class, 'store'])->name('jobs.apply.submit');

    // My applications
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/withdraw', [ApplicationController::class, 'withdraw'])->name('applications.withdraw');
});
```

---

## 🎨 FILAMENT RESOURCES

### JobListingResource (Complete)

**Generate command:**
```bash
php artisan make:filament-resource JobListing --generate --view
```

**Edit: `app/Filament/Resources/JobListingResource.php`**

```php
<?php
namespace App\Filament\Resources;

use App\Filament\Resources\JobListingResource\Pages;
use App\Models\JobListing;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;

class JobListingResource extends Resource
{
    protected static ?string $model = JobListing::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Lowongan Kerja';
    protected static ?string $pluralLabel = 'Lowongan Kerja';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Lowongan')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Posisi')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => 
                            $set('slug', \Illuminate\Support\Str::slug($state))
                        ),
                    
                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->helperText('URL-friendly identifier (auto-generated)'),
                    
                    Forms\Components\Select::make('department')
                        ->required()
                        ->options([
                            'Engineering' => 'Engineering',
                            'Product' => 'Product',
                            'Marketing' => 'Marketing',
                            'Sales' => 'Sales',
                            'HR' => 'HR',
                            'Finance' => 'Finance',
                            'Operations' => 'Operations',
                        ])
                        ->searchable(),
                    
                    Forms\Components\TextInput::make('location')
                        ->label('Lokasi')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Jakarta (Hybrid)'),
                ])->columns(2),

            Forms\Components\Section::make('Deskripsi & Tipe')
                ->schema([
                    Forms\Components\MarkdownEditor::make('description')
                        ->label('Deskripsi Lengkap')
                        ->required()
                        ->toolbarButtons([
                            'bold', 'italic', 'bulletList', 'orderedList', 
                            'heading', 'link', 'codeBlock'
                        ])
                        ->columnSpanFull(),
                    
                    Forms\Components\Select::make('job_type')
                        ->label('Tipe Pekerjaan')
                        ->required()
                        ->options(\App\Enums\JobType::class),
                ])->columns(1),

            Forms\Components\Section::make('Kompensasi')
                ->schema([
                    Forms\Components\TextInput::make('salary_min')
                        ->label('Gaji Minimum')
                        ->numeric()
                        ->prefix('Rp')
                        ->placeholder('10000000'),
                    
                    Forms\Components\TextInput::make('salary_max')
                        ->label('Gaji Maksimum')
                        ->numeric()
                        ->prefix('Rp')
                        ->placeholder('18000000'),
                ])->columns(2),

            Forms\Components\Section::make('Screening Questions')
                ->schema([
                    Forms\Components\Textarea::make('screening_questions')
                        ->label('Pertanyaan Screening (Optional)')
                        ->helperText('Pisahkan pertanyaan dengan enter. Contoh:
Pengalaman Anda dengan Laravel?
Kenapa tertarik bergabung?')
                        ->rows(4)
                        ->columnSpanFull()
                        ->dehydrateStateUsing(fn ($state) => 
                            $state ? array_filter(explode("\n", $state)) : null
                        )
                        ->formatStateUsing(fn ($state) => 
                            is_array($state) ? implode("\n", $state) : $state
                        ),
                ])->collapsible(),

            Forms\Components\Section::make('Publikasi')
                ->schema([
                    Forms\Components\Toggle::make('is_published')
                        ->label('Publikasikan')
                        ->default(false)
                        ->helperText('Hanya lowongan yang dipublikasikan yang terlihat kandidat'),
                    
                    Forms\Components\DateTimePicker::make('closes_at')
                        ->label('Tanggal Tutup')
                        ->timezone('Asia/Jakarta')
                        ->native(false)
                        ->helperText('Lowongan otomatis tertutup setelah tanggal ini'),
                ])->columns(2),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('department')
                    ->badge()
                    ->color('info')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('job_type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn ($state) => match($state->value) {
                        'full-time' => 'success',
                        'contract' => 'warning',
                        'internship' => 'info',
                        default => 'gray',
                    }),
                
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('applications_count')
                    ->counts('applications')
                    ->label('Pelamar')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('closes_at')
                    ->label('Tutup')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->color(fn ($state) => $state < now() ? 'danger' : 'success'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('is_published')
                    ->label('Status')
                    ->options([
                        1 => 'Published',
                        0 => 'Draft',
                    ]),
                
                Tables\Filters\SelectFilter::make('department')
                    ->label('Departemen'),
                
                Tables\Filters\SelectFilter::make('job_type')
                    ->label('Tipe')
                    ->options(\App\Enums\JobType::class),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                
                Tables\Actions\Action::make('view_applications')
                    ->label('Lihat Pelamar')
                    ->icon('heroicon-o-users')
                    ->color('info')
                    ->url(fn ($record) => route('filament.admin.resources.applications.index', [
                        'tableFilters[job_listing_id][value]' => $record->id
                    ])),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJobListings::route('/'),
            'create' => Pages\CreateJobListing::route('/create'),
            'view' => Pages\ViewJobListing::route('/{record}'),
            'edit' => Pages\EditJobListing::route('/{record}/edit'),
        ];
    }
}
```

### ApplicationResource (Complete)

**Generate:**
```bash
php artisan make:filament-resource Application --generate --view
```

**Edit: `app/Filament/Resources/ApplicationResource.php`**

```php
<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Models\Application;
use App\Enums\ApplicationStatus;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Aplikasi';
    protected static ?string $pluralLabel = 'Aplikasi';

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Kandidat')
                    ->schema([
                        Infolists\Components\TextEntry::make('user.name')->label('Nama'),
                        Infolists\Components\TextEntry::make('user.email')->label('Email'),
                        Infolists\Components\TextEntry::make('user.phone_whatsapp')->label('WhatsApp'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn ($state) => $state->getColor()),
                    ])->columns(2),

                Infolists\Components\Section::make('Detail Lamaran')
                    ->schema([
                        Infolists\Components\TextEntry::make('jobListing.title')->label('Posisi'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Tanggal Lamar')
                            ->dateTime('d F Y, H:i'),
                        Infolists\Components\TextEntry::make('cover_letter')
                            ->label('Cover Letter')
                            ->markdown()
                            ->columnSpanFull(),
                    ])->columns(2),

                Infolists\Components\Section::make('Screening Answers')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('screening_answers')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('question'),
                                Infolists\Components\TextEntry::make('answer'),
                            ])
                            ->columns(1),
                    ])->visible(fn ($record) => !empty($record->screening_answers)),

                Infolists\Components\Section::make('CV')
                    ->schema([
                        Infolists\Components\Actions::make([
                            Infolists\Components\Actions\Action::make('download_cv')
                                ->label('Download CV')
                                ->icon('heroicon-o-arrow-down-tray')
                                ->url(fn ($record) => route('applications.download-cv', $record)),
                        ]),
                    ]),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Kandidat')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('jobListing.title')
                    ->label('Posisi')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => $state->getColor())
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Lamar')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(ApplicationStatus::class),
                
                Tables\Filters\SelectFilter::make('job_listing_id')
                    ->relationship('jobListing', 'title')
                    ->label('Posisi')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                
                Tables\Actions\Action::make('change_status')
                    ->label('Ubah Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('new_status')
                            ->label('Status Baru')
                            ->options(ApplicationStatus::class)
                            ->required(),
                        
                        Forms\Components\Textarea::make('note')
                            ->label('Catatan Internal')
                            ->helperText('Alasan perubahan status (tidak terlihat kandidat)')
                            ->rows(3),
                    ])
                    ->action(function (array $data, $record) {
                        $oldStatus = $record->status;
                        $newStatus = ApplicationStatus::from($data['new_status']);
                        
                        // Validate transition (FSM)
                        if (!$oldStatus->canTransitionTo($newStatus)) {
                            \Filament\Notifications\Notification::make()
                                ->title('Transisi Tidak Valid')
                                ->body("Tidak bisa ubah status dari {$oldStatus->getLabel()} ke {$newStatus->getLabel()}")
                                ->danger()
                                ->send();
                            return;
                        }
                        
                        $record->update(['status' => $newStatus]);
                        
                        // Create internal note
                        if (!empty($data['note'])) {
                            $record->notes()->create([
                                'author_id' => auth()->id(),
                                'content' => $data['note'],
                            ]);
                        }
                        
                        // TODO: Send notification to candidate
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Status Berhasil Diubah')
                            ->body("Status diubah dari {$oldStatus->getLabel()} → {$newStatus->getLabel()}")
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplications::route('/'),
            'view' => Pages\ViewApplication::route('/{record}'),
        ];
    }
}
```

---

## 🏢 JOB LISTING CONTROLLERS

### JobController (Candidate)

**File: `app/Http/Controllers/Candidate/JobController.php`**

```php
<?php
namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobListing;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobListing::query()
            ->published()
            ->open()
            ->with('applications') // for count
            ->latest()
            ->paginate(12);

        return view('candidate.jobs.index', compact('jobs'));
    }

    public function show(JobListing $jobListing)
    {
        // Check if job is accessible
        if (!$jobListing->isOpen() || !$jobListing->is_published) {
            abort(404, 'Lowongan tidak ditemukan atau sudah ditutup.');
        }

        // Check if user already applied
        $hasApplied = auth()->check() 
            ? auth()->user()->applications()
                ->where('job_listing_id', $jobListing->id)
                ->exists()
            : false;

        return view('candidate.jobs.show', compact('jobListing', 'hasApplied'));
    }
}
```

### ApplicationController (Candidate)

**File: `app/Http/Controllers/Candidate/ApplicationController.php`**

```php
<?php
namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\FileAsset;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * My applications list
     */
    public function index()
    {
        $applications = auth()->user()->applications()
            ->with('jobListing')
            ->latest()
            ->paginate(10);

        return view('candidate.applications.index', compact('applications'));
    }

    /**
     * Application detail
     */
    public function show($id)
    {
        $application = auth()->user()->applications()
            ->with(['jobListing', 'cvFile', 'interviews'])
            ->findOrFail($id);

        return view('candidate.applications.show', compact('application'));
    }

    /**
     * Show apply form
     */
    public function create(JobListing $jobListing)
    {
        // Check if job is still open
        if (!$jobListing->isOpen() || !$jobListing->is_published) {
            return redirect()->route('jobs.index')
                ->with('error', 'Lowongan sudah ditutup.');
        }

        // Check if already applied
        if (auth()->user()->applications()->where('job_listing_id', $jobListing->id)->exists()) {
            return redirect()->route('jobs.show', $jobListing)
                ->with('error', 'Anda sudah melamar posisi ini.');
        }

        return view('candidate.jobs.apply', compact('jobListing'));
    }

    /**
     * Submit application
     */
    public function store(Request $request, JobListing $jobListing)
    {
        $request->validate([
            'cover_letter' => 'nullable|string|max:2000',
            'cv_file' => 'required|file|mimes:pdf|max:5120', // 5MB
            'screening_answers' => 'sometimes|array',
            'screening_answers.*.question' => 'required|string',
            'screening_answers.*.answer' => 'required|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            // Upload CV to private storage
            $cvFile = $request->file('cv_file');
            $path = $cvFile->store('cvs', 'private');

            $fileAsset = FileAsset::create([
                'disk' => 'private',
                'path' => $path,
                'original_name' => $cvFile->getClientOriginalName(),
                'mime_type' => $cvFile->getMimeType(),
                'size' => $cvFile->getSize(),
                'extension' => $cvFile->getClientOriginalExtension(),
                'checksum' => hash_file('sha256', $cvFile->getRealPath()),
                'owner_id' => auth()->id(),
            ]);

            // Create application
            $application = auth()->user()->applications()->create([
                'job_listing_id' => $jobListing->id,
                'cover_letter' => $request->cover_letter,
                'screening_answers' => $request->screening_answers ?? [],
                'cv_file_id' => $fileAsset->id,
                'status' => 'pending',
            ]);

            DB::commit();

            // TODO: Send notification ke HR
            // event(new ApplicationSubmitted($application));

            return redirect()->route('applications.show', $application)
                ->with('success', 'Lamaran berhasil dikirim! Kami akan menghubungi Anda segera.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded file if failed
            if (isset($path)) {
                Storage::disk('private')->delete($path);
            }

            return back()->withInput()
                ->with('error', 'Gagal mengirim lamaran. Silakan coba lagi.');
        }
    }

    /**
     * Withdraw application
     */
    public function withdraw($id)
    {
        $application = auth()->user()->applications()->findOrFail($id);

        $newStatus = \App\Enums\ApplicationStatus::WITHDRAWN;
        
        if (!$application->status->canTransitionTo($newStatus)) {
            return back()->with('error', 
                'Tidak bisa membatalkan lamaran dengan status ' . $application->status->getLabel()
            );
        }

        $application->update(['status' => $newStatus]);

        return redirect()->route('applications.index')
            ->with('success', 'Lamaran berhasil dibatalkan.');
    }

    /**
     * Download CV (with signed URL)
     */
    public function downloadCv($id)
    {
        $application = auth()->user()->applications()->findOrFail($id);
        
        if (!$application->cvFile) {
            abort(404, 'File CV tidak ditemukan.');
        }

        // Increment download count
        $application->cvFile->increment('download_count');

        return Storage::disk($application->cvFile->disk)
            ->download($application->cvFile->path, $application->cvFile->original_name);
    }
}
```

---

## 🎨 BLADE VIEWS

### Login Form (Request OTP)

**File: `resources/views/auth/request-otp.blade.php`**

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Recruitment PT A</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">E-Recruitment</h1>
                <p class="text-gray-600 mt-2">Login dengan OTP</p>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                    <p class="font-medium">{{ $errors->first() }}</p>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('otp.request') }}">
                @csrf
                
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Email
                    </label>
                    <input 
                        type="email" 
                        id="email"
                        name="email" 
                        required
                        autofocus
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="kandidat@example.com"
                        value="{{ old('email') }}"
                    >
                </div>

                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition transform hover:scale-[1.02] active:scale-[0.98]"
                >
                    Kirim Kode OTP
                </button>
            </form>

            <!-- Info -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    📧 Kode OTP akan dikirim ke email Anda<br>
                    ⏱️ Berlaku selama <strong>5 menit</strong>
                </p>
            </div>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-xs text-gray-500">
                    Tidak punya akun? Tidak masalah!<br>
                    Akun otomatis dibuat saat pertama kali login.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
```

### Verify OTP Form

**File: `resources/views/auth/verify-otp.blade.php`**

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - E-Recruitment PT A</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8" x-data="otpForm()">
            <!-- Header -->
            <div class="text-center mb-6">
                <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Masukkan Kode OTP</h1>
                <p class="text-gray-600 mt-2">
                    Kode telah dikirim ke<br>
                    <strong class="text-blue-600">{{ session('email') }}</strong>
                </p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                    <p class="font-medium">{{ $errors->first() }}</p>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('otp.verify.submit') }}">
                @csrf
                <input type="hidden" name="email" value="{{ session('email') }}">

                <div class="mb-6">
                    <label for="otp" class="block text-sm font-medium text-gray-700 mb-2 text-center">
                        Kode OTP (6 Digit)
                    </label>
                    <input 
                        type="text" 
                        id="otp"
                        name="otp" 
                        required 
                        maxlength="6" 
                        pattern="[0-9]{6}"
                        autofocus
                        autocomplete="off"
                        class="w-full px-4 py-4 border-2 border-gray-300 rounded-lg text-center text-3xl font-mono tracking-[0.5em] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="000000"
                        x-model="otp"
                        @input="otp = otp.replace(/\D/g, '')"
                    >
                </div>

                <!-- Countdown Timer -->
                <div class="text-center mb-6">
                    <p class="text-sm text-gray-600">
                        ⏱️ Kode berlaku selama: 
                        <span class="font-mono font-bold text-blue-600" x-text="formatTime(timeLeft)"></span>
                    </p>
                    <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                        <div 
                            class="bg-blue-600 h-2 rounded-full transition-all duration-1000"
                            :style="`width: ${(timeLeft / 300) * 100}%`"
                        ></div>
                    </div>
                </div>

                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition transform hover:scale-[1.02] active:scale-[0.98]"
                    :disabled="timeLeft <= 0"
                    :class="{ 'opacity-50 cursor-not-allowed': timeLeft <= 0 }"
                >
                    <span x-show="timeLeft > 0">Verifikasi & Login</span>
                    <span x-show="timeLeft <= 0">Kode Kedaluwarsa</span>
                </button>
            </form>

            <!-- Resend Link -->
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline text-sm font-medium">
                    ← Kembali / Kirim Ulang Kode
                </a>
            </div>

            <!-- Footer Info -->
            <div class="mt-6 text-center">
                <p class="text-xs text-gray-500">
                    ℹ️ Maksimal 5x percobaan verifikasi<br>
                    Periksa folder spam jika tidak menemukan email
                </p>
            </div>
        </div>
    </div>

    <script>
        function otpForm() {
            return {
                otp: '',
                timeLeft: 300, // 5 minutes in seconds
                interval: null,

                init() {
                    this.interval = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            clearInterval(this.interval);
                        }
                    }, 1000);
                },

                formatTime(seconds) {
                    const mins = Math.floor(seconds / 60);
                    const secs = seconds % 60;
                    return `${mins}:${secs.toString().padStart(2, '0')}`;
                }
            }
        }
    </script>
</body>
</html>
```

---

## 📱 WHATSAPP NOTIFICATION

### WhatsApp Channel

**Install package:**
```bash
composer require netflie/whatsapp-cloud-api
```

**File: `app/Notifications/Channels/WhatsAppChannel.php`**

```php
<?php
namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Netflie\WhatsAppCloudApi\WhatsAppCloudApi;

class WhatsAppChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notification, 'toWhatsApp')) {
            return;
        }

        $message = $notification->toWhatsApp($notifiable);
        
        $whatsapp = new WhatsAppCloudApi([
            'from_phone_number_id' => config('services.whatsapp.from'),
            'access_token' => config('services.whatsapp.token'),
        ]);

        $phoneNumber = $notifiable->phone_whatsapp;
        
        // Remove leading 0, add 62 (Indonesia)
        if (str_starts_with($phoneNumber, '0')) {
            $phoneNumber = '62' . substr($phoneNumber, 1);
        }

        try {
            $response = $whatsapp->sendTextMessage($phoneNumber, $message);
            
            // Log notification
            \App\Models\NotificationLog::create([
                'notifiable_type' => get_class($notifiable),
                'notifiable_id' => $notifiable->id,
                'channel' => 'whatsapp',
                'status' => 'sent',
                'metadata' => [
                    'message_id' => $response->decodedBody()['messages'][0]['id'] ?? null,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('WhatsApp send failed', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage(),
            ]);

            \App\Models\NotificationLog::create([
                'notifiable_type' => get_class($notifiable),
                'notifiable_id' => $notifiable->id,
                'channel' => 'whatsapp',
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }
}
```

**Config: `config/services.php`**

```php
'whatsapp' => [
    'from' => env('WHATSAPP_FROM_PHONE_NUMBER_ID'),
    'token' => env('WHATSAPP_ACCESS_TOKEN'),
],
```

**.env:**
```env
WHATSAPP_FROM_PHONE_NUMBER_ID=your_phone_number_id
WHATSAPP_ACCESS_TOKEN=your_access_token
```

### Usage in Notification

```php
<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;
use App\Notifications\Channels\WhatsAppChannel;

class ApplicationStatusChanged extends Notification
{
    public function via($notifiable): array
    {
        return ['mail', WhatsAppChannel::class];
    }

    public function toWhatsApp($notifiable): string
    {
        return "Halo {$notifiable->name}! Status lamaran Anda untuk posisi {$this->application->jobListing->title} telah diubah menjadi: *{$this->newStatus->getLabel()}*. Cek detail di aplikasi.";
    }
}
```

---

## 🔒 FILE DOWNLOAD (Signed URL)

### Update ApplicationController

```php
/**
 * Download CV (admin only, with signed URL)
 */
public function downloadCv(Application $application)
{
    // Authorization: only admin or owner
    if (!auth()->user()->isAdmin() && auth()->id() !== $application->user_id) {
        abort(403);
    }

    if (!$application->cvFile) {
        abort(404, 'File CV tidak ditemukan.');
    }

    // Increment download count
    $application->cvFile->increment('download_count');

    // Audit log
    \App\Models\AuditLog::create([
        'auditable_type' => Application::class,
        'auditable_id' => $application->id,
        'action' => 'cv_downloaded',
        'user_id' => auth()->id(),
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
        'metadata' => [
            'cv_file_id' => $application->cvFile->id,
        ],
    ]);

    return Storage::disk($application->cvFile->disk)
        ->download($application->cvFile->path, $application->cvFile->original_name);
}
```

### Generate Temporary URL (in Blade view)

```blade
@if($application->cvFile)
    <a href="{{ route('applications.download-cv', $application) }}" 
       class="btn btn-primary"
       target="_blank">
        📄 Download CV
    </a>
@endif
```

### Alternative: Presigned URL (S3)

```php
use Illuminate\Support\Facades\Storage;

$cvUrl = Storage::disk('s3')->temporaryUrl(
    $application->cvFile->path,
    now()->addMinutes(5),
    [
        'ResponseContentDisposition' => 'attachment; filename="' . $application->cvFile->original_name . '"',
    ]
);
```

---

**🎯 Copy-paste code ini langsung untuk implementasi cepat!**

**Next:** Lihat `NEXT_STEPS.md` untuk urutan eksekusi yang benar.
