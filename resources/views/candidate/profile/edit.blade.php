<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50">
    @include('candidate.partials.nav')

    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="{{ route('candidate.profile.show') }}" class="text-blue-600 hover:text-blue-700">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Profil
            </a>
            <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Profil</h1>
            <p class="text-gray-600 mt-1">Perbarui informasi profil Anda</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <strong>Terdapat kesalahan:</strong>
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('candidate.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-user-circle mr-2 text-blue-600"></i>Informasi Pribadi
                </h3>

                <!-- Photo Upload -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                    <div class="flex items-center space-x-4">
                        @if($profile->photo_path)
                            <img src="{{ route('candidate.profile.photo', $profile->id) }}" 
                                 alt="Foto Profil" 
                                 class="w-20 h-20 rounded-full object-cover border-2 border-gray-300">
                        @else
                            <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-user text-3xl text-gray-400"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <input type="file" name="photo" id="photo" accept="image/jpeg,image/jpg,image/png" 
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-gray-500 mt-1">JPG, JPEG, atau PNG. Maksimal 2MB</p>
                        </div>
                        @if($profile->photo_path)
                            <form action="{{ route('candidate.profile.photo.delete') }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="08123456789">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="date_of_birth" 
                               value="{{ old('date_of_birth', $profile->date_of_birth ? $profile->date_of_birth->format('Y-m-d') : '') }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select name="gender" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Pilih...</option>
                            <option value="male" {{ old('gender', $profile->gender) == 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ old('gender', $profile->gender) == 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', $profile->postal_code) }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="12345">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea name="address" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Jalan, No., RT/RW, Kelurahan">{{ old('address', $profile->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kota <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="city" value="{{ old('city', $profile->city) }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Jakarta">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province', $profile->province) }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="DKI Jakarta">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bio Singkat</label>
                    <textarea name="bio" rows="3" maxlength="500"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Ceritakan tentang diri Anda (maksimal 500 karakter)">{{ old('bio', $profile->bio) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Maksimal 500 karakter</p>
                </div>
            </div>

            <!-- Education -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>Pendidikan Terakhir
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jenjang <span class="text-red-500">*</span>
                        </label>
                        <select name="education_level" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Pilih...</option>
                            <option value="SMA/SMK" {{ old('education_level', $profile->education_level) == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                            <option value="D3" {{ old('education_level', $profile->education_level) == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="S1" {{ old('education_level', $profile->education_level) == 'S1' ? 'selected' : '' }}>S1</option>
                            <option value="S2" {{ old('education_level', $profile->education_level) == 'S2' ? 'selected' : '' }}>S2</option>
                            <option value="S3" {{ old('education_level', $profile->education_level) == 'S3' ? 'selected' : '' }}>S3</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Institusi/Universitas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="institution" value="{{ old('institution', $profile->institution) }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Universitas Indonesia">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                        <input type="text" name="major" value="{{ old('major', $profile->major) }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Teknik Informatika">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Lulus</label>
                        <input type="number" name="graduation_year" value="{{ old('graduation_year', $profile->graduation_year) }}" 
                               min="1950" max="{{ date('Y') + 5 }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="2024">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">IPK (opsional)</label>
                        <input type="number" name="gpa" value="{{ old('gpa', $profile->gpa) }}" 
                               step="0.01" min="0" max="4"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="3.75">
                    </div>
                </div>
            </div>

            <!-- Work Experience (Dynamic) -->
            <div class="bg-white rounded-lg shadow-sm p-6" x-data="workExperience()">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center justify-between">
                    <span><i class="fas fa-briefcase mr-2 text-blue-600"></i>Pengalaman Kerja</span>
                    <button type="button" @click="addExperience()" 
                            class="bg-blue-600 text-white px-4 py-1 rounded-lg hover:bg-blue-700 text-sm">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </h3>

                <template x-if="experiences.length === 0">
                    <p class="text-gray-500 italic">Belum ada pengalaman kerja. Klik "Tambah" untuk menambahkan.</p>
                </template>

                <div class="space-y-4">
                    <template x-for="(exp, index) in experiences" :key="index">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">Pengalaman <span x-text="index + 1"></span></h4>
                                <button type="button" @click="removeExperience(index)" 
                                        class="text-red-600 hover:text-red-700 text-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Perusahaan</label>
                                    <input type="text" :name="'work_experience['+index+'][company]'" x-model="exp.company"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Posisi</label>
                                    <input type="text" :name="'work_experience['+index+'][position]'" x-model="exp.position"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Mulai</label>
                                    <input type="date" :name="'work_experience['+index+'][start_date]'" x-model="exp.start_date"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Selesai (kosongkan jika masih bekerja)</label>
                                    <input type="date" :name="'work_experience['+index+'][end_date]'" x-model="exp.end_date"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                <textarea :name="'work_experience['+index+'][description]'" x-model="exp.description" rows="2"
                                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Skills (Dynamic) -->
            <div class="bg-white rounded-lg shadow-sm p-6" x-data="skillsManager()">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center justify-between">
                    <span><i class="fas fa-tools mr-2 text-blue-600"></i>Keahlian</span>
                    <button type="button" @click="addSkill()" 
                            class="bg-blue-600 text-white px-4 py-1 rounded-lg hover:bg-blue-700 text-sm">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </h3>

                <div class="flex flex-wrap gap-2">
                    <template x-for="(skill, index) in skills" :key="index">
                        <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full flex items-center space-x-2">
                            <input type="text" :name="'skills['+index+']'" x-model="skills[index]"
                                   class="bg-transparent border-none focus:outline-none text-sm w-24"
                                   placeholder="Skill">
                            <button type="button" @click="removeSkill(index)" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Languages (Dynamic) -->
            <div class="bg-white rounded-lg shadow-sm p-6" x-data="languagesManager()">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center justify-between">
                    <span><i class="fas fa-language mr-2 text-blue-600"></i>Bahasa</span>
                    <button type="button" @click="addLanguage()" 
                            class="bg-blue-600 text-white px-4 py-1 rounded-lg hover:bg-blue-700 text-sm">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </h3>

                <div class="space-y-3">
                    <template x-for="(lang, index) in languages" :key="index">
                        <div class="flex items-center space-x-3">
                            <input type="text" :name="'languages['+index+'][language]'" x-model="lang.language"
                                   class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Nama bahasa">
                            <select :name="'languages['+index+'][proficiency]'" x-model="lang.proficiency"
                                    class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Tingkat</option>
                                <option value="Basic">Basic</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Fluent">Fluent</option>
                                <option value="Native">Native</option>
                            </select>
                            <button type="button" @click="removeLanguage(index)" class="text-red-600 hover:text-red-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Social Media -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-link mr-2 text-blue-600"></i>Link Sosial & Portfolio
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="https://linkedin.com/in/username">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Portfolio/Website URL</label>
                        <input type="url" name="portfolio_url" value="{{ old('portfolio_url', $profile->portfolio_url) }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="https://portfolio.com">
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-between bg-white rounded-lg shadow-sm p-6">
                <a href="{{ route('candidate.profile.show') }}" class="text-gray-600 hover:text-gray-700">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                    <i class="fas fa-save mr-2"></i>Simpan Profil
                </button>
            </div>
        </form>
    </div>

    <script>
        // Work Experience Manager
        function workExperience() {
            return {
                experiences: @json(old('work_experience', $profile->work_experience ?? [])),
                addExperience() {
                    this.experiences.push({
                        company: '',
                        position: '',
                        start_date: '',
                        end_date: '',
                        description: ''
                    });
                },
                removeExperience(index) {
                    this.experiences.splice(index, 1);
                }
            }
        }

        // Skills Manager
        function skillsManager() {
            return {
                skills: @json(old('skills', $profile->skills ?? [])),
                addSkill() {
                    this.skills.push('');
                },
                removeSkill(index) {
                    this.skills.splice(index, 1);
                }
            }
        }

        // Languages Manager
        function languagesManager() {
            return {
                languages: @json(old('languages', $profile->languages ?? [])),
                addLanguage() {
                    this.languages.push({ language: '', proficiency: '' });
                },
                removeLanguage(index) {
                    this.languages.splice(index, 1);
                }
            }
        }
    </script>
</body>
</html>
