<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Tempat Makan | HangSpot</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F6F4] text-[#1F2937] font-['Plus_Jakarta_Sans'] antialiased m-0">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-[260px] bg-white border-r border-[#E5E7EB] p-6 flex flex-col flex-shrink-0 fixed h-full z-10 left-0 top-0 overflow-y-auto hidden md:flex">
        <div class="flex items-center gap-3 mb-12">
            <img src="{{ asset('icons/hangspot.png') }}" alt="Logo" class="w-[50px] h-auto">
            <span class="text-xl font-semibold">HangSpot</span>
        </div>
        <nav class="flex flex-col gap-3 flex-1">
            <a href="#" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-medium bg-[#FFF3E8] text-[#E8792E]">
                <i class="ph ph-fork-knife text-lg"></i> Tempat Makan
            </a>
            <div class="h-px bg-[#E6DFDB] my-5"></div>
            <form action="{{ route('admin.logout') }}" method="GET">
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-[#DC2626] font-medium mt-auto hover:bg-red-50 transition-colors">
                    <i class="ph ph-sign-out text-lg"></i> Logout
                </button>
            </form>
        </nav>
    </aside>

    {{-- Content --}}
    <main class="flex-1 p-8 md:ml-[260px]">
        @if(session('success'))
        <div class="bg-[#DCFCE7] text-[#166534] p-3 rounded-lg mb-5 flex items-center gap-2">
            <i class="ph ph-check-circle text-lg"></i>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-[#1E1E1E] text-[#D4D4D4] p-4 rounded-lg mb-5 font-mono text-sm shadow-lg border-l-4 border-red-500">
            <div class="flex items-center gap-2 mb-2 text-red-400 font-bold border-b border-gray-700 pb-2">
                <i class="ph ph-terminal-window text-lg"></i> SYSTEM ERROR
            </div>
            <div class="whitespace-pre-wrap leading-relaxed">{{ session('error') }}</div>
        </div>
        @endif

        @if ($errors->any())
        <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-5">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-[26px] font-bold m-0 leading-tight">Manajemen Tempat Makan</h1>
                <p class="mt-1.5 text-[#6B7280]">Kelola semua data tempat makan, tambah, edit, atau hapus.</p>
            </div>
            <button class="bg-[#E8792E] text-white px-4.5 py-3 rounded-[10px] font-semibold flex items-center gap-2 hover:opacity-90 transition-opacity shadow-sm" id="openModal">
                <i class="ph ph-plus text-lg"></i> Tambah Tempat Baru
            </button>
        </div>

        <form action="{{ route('admin.tempat.index') }}" method="GET" class="bg-white p-5 rounded-[14px] flex flex-col md:flex-row gap-3 items-center mb-5 shadow-sm border border-[#F3F4F6]">
            <div class="relative w-full">
                <i class="ph ph-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-lg"></i>
                <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-10 pr-3.5 py-2.5 rounded-[10px] border border-[#E5E7EB] focus:outline-none focus:ring-2 focus:ring-[#E8792E]/20 focus:border-[#E8792E] transition-all" placeholder="Cari berdasarkan nama atau alamat...">
            </div>
            <select name="kategori" onchange="this.form.submit()" class="w-full md:w-auto px-3.5 py-2.5 rounded-[10px] border border-[#E5E7EB] bg-white focus:outline-none focus:ring-2 focus:ring-[#E8792E]/20 focus:border-[#E8792E] transition-all cursor-pointer">
                <option value="">Semua Kategori</option>
                <option value="1" {{ request('kategori') == '1' ? 'selected' : '' }}>Cafe</option>
                <option value="2" {{ request('kategori') == '2' ? 'selected' : '' }}>Restoran</option>
                <option value="3" {{ request('kategori') == '3' ? 'selected' : '' }}>Snack</option>
            </select>
            <!-- Kota Filter (Placeholder) -->
            <select class="w-full md:w-auto px-3.5 py-2.5 rounded-[10px] border border-[#E5E7EB] bg-white text-gray-400 cursor-not-allowed" disabled><option>Filter Kota (WIP)</option></select>
        </form>

        <div class="bg-white rounded-[14px] overflow-hidden shadow-sm border border-[#F3F4F6]">
            <table class="w-full border-collapse" id="mainTable">
                <thead class="bg-[#EFEDEA]">
                    <tr>
                        <th class="px-4 py-3.5 text-left text-sm font-semibold border-b border-[#E5E7EB]">Nama Tempat</th>
                        <th class="px-4 py-3.5 text-left text-sm font-semibold border-b border-[#E5E7EB]">Alamat</th>
                        <th class="px-4 py-3.5 text-left text-sm font-semibold border-b border-[#E5E7EB]">Kategori</th>
                        <th class="px-4 py-3.5 text-left text-sm font-semibold border-b border-[#E5E7EB]">Status</th>
                        <th class="px-4 py-3.5 text-left text-sm font-semibold border-b border-[#E5E7EB]">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($tempat as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3.5 border-b border-[#E5E7EB]">
                            <div class="font-semibold text-[#111827]">{{ $item->nama }}</div>
                        </td>
                        <td class="px-4 py-3.5 border-b border-[#E5E7EB] text-[#6B7280]">{{ $item->alamat }}</td>
                        <td class="px-4 py-3.5 border-b border-[#E5E7EB]">
                            <span class="bg-[#F3F4F6] px-2.5 py-1 rounded-md font-medium text-xs text-gray-700">
                                {{ $item->kategori_id }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 border-b border-[#E5E7EB]">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                                {{ ($item->status ?? 'active') == 'active' ? 'bg-[#DCFCE7] text-[#166534]' : 'bg-red-50 text-red-700' }}">
                                {{ ucfirst($item->status ?? 'active') }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 border-b border-[#E5E7EB]">
                            <div class="flex items-center gap-2">
                                <button onclick="openEditModal({{ json_encode($item) }})" class="text-[#6B7280] hover:text-[#E8792E] text-lg transition-colors">
                                    <i class="ph ph-pencil-simple"></i>
                                </button>
                                <form action="{{ route('admin.tempat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');" class="inline-block m-0 p-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#6B7280] hover:text-[#DC2626] text-lg transition-colors flex items-center justify-center"><i class="ph ph-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                            <div class="flex flex-col items-center gap-2">
                                <i class="ph ph-folder-dashed text-4xl text-gray-300"></i>
                                <span>Belum ada data tempat makan.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

{{-- MODAL --}}
<div class="fixed inset-0 bg-black/35 hidden justify-center items-center z-50 backdrop-blur-sm transition-all" id="modalTambah">
    <form id="formTempat"
          class="bg-white w-full max-w-[1180px] max-h-[90vh] rounded-[18px] flex flex-col shadow-xl overflow-hidden m-4"
          action="{{ route('admin.tempat.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        <div id="methodField"></div>

        <div class="px-8 py-6 border-b border-[#E6DFDB] flex justify-between items-start bg-white z-10">
            <div>
                <h2 class="text-xl font-bold m-0" id="modalTitle">Tambah Tempat Baru</h2>
                <p class="mt-1 text-sm text-[#6B7280]">Isi detail lengkap tempat makan di bawah ini.</p>
            </div>
            <button type="button" class="text-3xl text-gray-400 hover:text-gray-600 transition-colors leading-none" id="closeModal">&times;</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-[1.05fr_0.95fr] gap-7 p-8 overflow-y-auto">

            <!-- LEFT -->
            <div class="flex flex-col gap-4">
                <div class="space-y-1.5">
                    <label class="text-sm font-medium block text-gray-700">Nama Tempat <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" id="inputNama" required placeholder="Contoh: Kopi Kenangan" class="w-full px-3.5 py-3 rounded-[10px] border border-[#E5E7EB] text-sm focus:outline-none focus:border-[#E8792E] focus:ring-1 focus:ring-[#E8792E] transition-all placeholder:text-gray-400">
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-medium block text-gray-700">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="alamat" id="inputAlamat" required placeholder="Jl. Jendral Sudirman No. 10" class="w-full px-3.5 py-3 rounded-[10px] border border-[#E5E7EB] text-sm focus:outline-none focus:border-[#E8792E] focus:ring-1 focus:ring-[#E8792E] transition-all placeholder:text-gray-400">
                </div>





                <div class="space-y-1.5">
                    <label class="text-sm font-medium block text-gray-700">Deskripsi</label>
                    <textarea rows="4" name="deskripsi" id="inputDeskripsi" placeholder="Deskripsi singkat tentang tempat..." class="w-full px-3.5 py-3 rounded-[10px] border border-[#E5E7EB] text-sm focus:outline-none focus:border-[#E8792E] focus:ring-1 focus:ring-[#E8792E] transition-all resize-none placeholder:text-gray-400"></textarea>
                </div>

                <!-- ADDED STATUS FIELD -->
                <div class="space-y-1.5">
                    <label class="text-sm font-medium block text-gray-700">Status</label>
                    <select name="status" id="inputStatus" class="w-full px-3.5 py-3 rounded-[10px] border border-[#E5E7EB] text-sm focus:outline-none focus:border-[#E8792E] focus:ring-1 focus:ring-[#E8792E] transition-all bg-white">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium block text-gray-700">Jam Buka</label>
                        <input type="time" name="jam_buka" id="inputJamBuka" class="w-full px-3.5 py-3 rounded-[10px] border border-[#E5E7EB] text-sm focus:outline-none focus:border-[#E8792E] focus:ring-1 focus:ring-[#E8792E] transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium block text-gray-700">Jam Tutup</label>
                        <input type="time" name="jam_tutup" id="inputJamTutup" class="w-full px-3.5 py-3 rounded-[10px] border border-[#E5E7EB] text-sm focus:outline-none focus:border-[#E8792E] focus:ring-1 focus:ring-[#E8792E] transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium block text-gray-700">Kategori</label>
                    <div class="flex gap-3">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="kategori_id" value="1" checked class="peer hidden" id="cat1">
                            <span class="flex items-center justify-center gap-2 py-3 px-3 border border-[#E5E7EB] rounded-[10px] text-sm font-medium text-gray-700 transition-all peer-checked:bg-[#E8792E] peer-checked:text-white peer-checked:border-[#E8792E] peer-checked:shadow-sm hover:bg-orange-50 hover:border-orange-200">
                                <i class="ph ph-coffee text-lg"></i> Cafe
                            </span>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="kategori_id" value="2" class="peer hidden" id="cat2">
                            <span class="flex items-center justify-center gap-2 py-3 px-3 border border-[#E5E7EB] rounded-[10px] text-sm font-medium text-gray-700 transition-all peer-checked:bg-[#E8792E] peer-checked:text-white peer-checked:border-[#E8792E] peer-checked:shadow-sm hover:bg-orange-50 hover:border-orange-200">
                                <i class="ph ph-bowl-food text-lg"></i> Restoran
                            </span>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="kategori_id" value="3" class="peer hidden" id="cat3">
                            <span class="flex items-center justify-center gap-2 py-3 px-3 border border-[#E5E7EB] rounded-[10px] text-sm font-medium text-gray-700 transition-all peer-checked:bg-[#E8792E] peer-checked:text-white peer-checked:border-[#E8792E] peer-checked:shadow-sm hover:bg-orange-50 hover:border-orange-200">
                                <i class="ph ph-cookie text-lg"></i> Snack
                            </span>
                        </label>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium block text-gray-700">Fasilitas</label>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-3.5">
                        @foreach(['Main Room', 'VIP Room', 'Outdoor Area', 'Wi-Fi', 'Parkir', 'Mushola', 'Smoking Area'] as $fasilitas)
                        <label class="flex items-center gap-2.5 text-sm text-gray-700 cursor-pointer group">
                            <input type="checkbox" name="fasilitas[]" value="{{ $fasilitas }}" class="w-4.5 h-4.5 rounded border-2 border-gray-300 text-[#E8792E] focus:ring-[#E8792E] focus:ring-offset-0 cursor-pointer inputFasilitas">
                            <span class="group-hover:text-[#E8792E] transition-colors">{{ $fasilitas }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="flex flex-col gap-5">
                <!-- Header Image -->
                <div class="space-y-2">
                    <span class="text-sm font-medium block text-gray-700">Unggah Gambar Header (Cover)</span>
                    <div class="border-2 border-dashed border-[#E6DFDB] rounded-2xl p-5 min-h-[140px] flex flex-col justify-center items-center text-center cursor-pointer bg-gray-50 hover:bg-[#FFF3E8] hover:border-[#E8792E] transition-all group bg-cover bg-center" id="preview-header" onclick="document.getElementById('input-header').click()">
                        <div class="upload-text group-hover:scale-105 transition-transform">
                            <i class="ph ph-upload-simple text-[#E8792E] text-2xl mb-1.5"></i>
                            <div class="text-sm font-medium text-gray-700">Klik untuk upload</div>
                            <small class="text-gray-400 text-xs mt-1">Satu Gambar Utama</small>
                        </div>
                    </div>
                    <input type="file" name="header_image" id="input-header" accept="image/*" class="hidden" onchange="previewSingle(this, 'preview-header')">
                </div>

                <!-- Menu Images -->
                <div class="space-y-2">
                    <span class="text-sm font-medium block text-gray-700">Unggah Gambar Menu</span>
                    <div class="border-2 border-dashed border-[#E6DFDB] rounded-2xl p-5 min-h-[120px] cursor-pointer bg-gray-50 hover:bg-[#FFF3E8] hover:border-[#E8792E] transition-all group" onclick="document.getElementById('input-menu').click()">
                        <div class="flex flex-col justify-center items-center text-center h-full upload-text group-hover:scale-105 transition-transform" id="text-menu">
                            <i class="ph ph-images text-[#E8792E] text-2xl mb-1.5"></i>
                            <div class="text-sm font-medium text-gray-700">Klik untuk upload</div>
                            <small class="text-gray-400 text-xs mt-1">Bisa pilih > 1 file</small>
                        </div>
                        <div class="flex gap-2.5 overflow-x-auto pb-2 mt-3 hidden w-full justify-start" id="gallery-menu"></div>
                    </div>
                    <input type="file" name="menu_images[]" id="input-menu" accept="image/*" multiple class="hidden" onchange="previewMultiple(this, 'gallery-menu', 'text-menu')">
                </div>

                <!-- Atmosphere Images -->
                <div class="space-y-2">
                    <span class="text-sm font-medium block text-gray-700">Unggah Gambar Suasana</span>
                    <div class="border-2 border-dashed border-[#E6DFDB] rounded-2xl p-5 min-h-[120px] cursor-pointer bg-gray-50 hover:bg-[#FFF3E8] hover:border-[#E8792E] transition-all group" onclick="document.getElementById('input-suasana').click()">
                        <div class="flex flex-col justify-center items-center text-center h-full upload-text group-hover:scale-105 transition-transform" id="text-suasana">
                            <i class="ph ph-camera text-[#E8792E] text-2xl mb-1.5"></i>
                            <div class="text-sm font-medium text-gray-700">Klik untuk upload</div>
                            <small class="text-gray-400 text-xs mt-1">Bisa pilih > 1 file</small>
                        </div>
                        <div class="flex gap-2.5 overflow-x-auto pb-2 mt-3 hidden w-full justify-start" id="gallery-suasana"></div>
                    </div>
                    <input type="file" name="atmosphere_images[]" id="input-suasana" accept="image/*" multiple class="hidden" onchange="previewMultiple(this, 'gallery-suasana', 'text-suasana')">
                </div>
            </div>

        </div>

        <div class="px-8 py-5 border-t border-[#E6DFDB] flex justify-end bg-gray-50 rounded-b-[18px]">
            <button type="button" class="px-6 py-3 rounded-[10px] text-gray-600 font-medium hover:bg-gray-100 mr-3 transition-colors" id="btnCancel">Batal</button>
            <button type="submit" class="bg-[#E8792E] text-white px-6 py-3 rounded-[10px] font-semibold hover:bg-[#d66a25] transition-colors shadow-sm">Simpan Data</button>
        </div>

    </form>
</div>

<script>
    // === LOGIKA MODAL ===
    const openModalBtn = document.getElementById('openModal');
    const modal = document.getElementById('modalTambah');
    const closeModal = document.getElementById('closeModal');
    const btnCancel = document.getElementById('btnCancel');
    
    // Form Elements
    const form = document.getElementById('formTempat');
    const modalTitle = document.getElementById('modalTitle');
    const methodField = document.getElementById('methodField');

    // Inputs
    const inputNama = document.getElementById('inputNama');
    const inputAlamat = document.getElementById('inputAlamat');
    const inputDeskripsi = document.getElementById('inputDeskripsi');
    const inputStatus = document.getElementById('inputStatus');
    const inputJamBuka = document.getElementById('inputJamBuka');
    const inputJamTutup = document.getElementById('inputJamTutup');

    const defaultAction = "{{ route('admin.tempat.store') }}";

    function hideModal() {
        if(modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function showModal() {
        if(modal) {
            // Reset Form for Create
            form.action = defaultAction;
            methodField.innerHTML = ''; // POST
            modalTitle.innerText = "Tambah Tempat Baru";
            form.reset();
            
            // Clear Images previews
            const headerPreview = document.getElementById('preview-header');
            if(headerPreview) {
                 headerPreview.style.backgroundImage = '';
                 headerPreview.querySelector('.upload-text').classList.remove('hidden');
            }
            document.getElementById('gallery-menu').innerHTML = '';
            document.getElementById('gallery-suasana').innerHTML = '';
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    if (openModalBtn) openModalBtn.addEventListener('click', showModal);
    if (closeModal) closeModal.addEventListener('click', hideModal);
    if (btnCancel) btnCancel.addEventListener('click', hideModal);
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) hideModal(); });

    // === EDIT MODAL LOGIC ===
    window.openEditModal = function(item) {
        if(modal) {
            // Set Action for Update
            form.action = `/admin/tempat/${item.id}`;
            methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            modalTitle.innerText = "Edit Tempat Makanan";

            // Populate Fields
            if(inputNama) inputNama.value = item.nama;
            if(inputAlamat) inputAlamat.value = item.alamat;
            if(inputDeskripsi) inputDeskripsi.value = item.deskripsi || '';
            if(inputStatus) inputStatus.value = item.status || 'active';
            if(inputJamBuka) inputJamBuka.value = item.jam_buka || '';
            if(inputJamTutup) inputJamTutup.value = item.jam_tutup || '';

            // Radio Category
            if(item.kategori_id) {
                const radio = document.getElementById(`cat${item.kategori_id}`);
                if(radio) radio.checked = true;
            }

            // Checkbox Fasilitas
            const checkboxes = document.querySelectorAll('.inputFasilitas');
            checkboxes.forEach(cb => cb.checked = false); // reset first
            
            if(item.fasilitas) {
                try {
                    let fasilitasArray = [];
                    // Handle JSON string or pre-parsed object
                    if (typeof item.fasilitas === 'string' && item.fasilitas.startsWith('[')) {
                         fasilitasArray = JSON.parse(item.fasilitas);
                    } else if (typeof item.fasilitas === 'string') {
                         fasilitasArray = [item.fasilitas]; // Fallback if single string
                    } else if (Array.isArray(item.fasilitas)) {
                         fasilitasArray = item.fasilitas;
                    }

                    checkboxes.forEach(cb => {
                        if(fasilitasArray.includes(cb.value)) {
                            cb.checked = true;
                        }
                    });
                } catch(e) {
                    console.error("Error parsing fasilitas", e);
                }
            }

            // Handle Image Preview if exists
            const headerPreview = document.getElementById('preview-header');
            if(item.header_image) {
                headerPreview.style.backgroundImage = `url(/storage/${item.header_image})`;
                headerPreview.querySelector('.upload-text').classList.add('hidden');
            } else {
                 headerPreview.style.backgroundImage = '';
                 headerPreview.querySelector('.upload-text').classList.remove('hidden');
            }

            // Clear galleries for update
            const galleryMenu = document.getElementById('gallery-menu');
            const gallerySuasana = document.getElementById('gallery-suasana');

            galleryMenu.innerHTML = '';
            gallerySuasana.innerHTML = '';

            const textMenu = document.getElementById('text-menu');
            const textSuasana = document.getElementById('text-suasana');
            
            if(textMenu) textMenu.classList.remove('hidden');
            if(textSuasana) textSuasana.classList.remove('hidden');

            if(item.galleries && item.galleries.length > 0) {
                item.galleries.forEach(img => {
                    const imgEl = document.createElement('img');
                    imgEl.src = `/storage/${img.path}`;
                    imgEl.className = 'flex-shrink-0 w-20 h-20 rounded-lg object-cover border border-gray-200';
                    
                    if(img.jenis === 'menu') {
                        galleryMenu.appendChild(imgEl);
                        if(textMenu) textMenu.classList.add('hidden');
                        galleryMenu.classList.remove('hidden');
                    } else if(img.jenis === 'suasana') {
                        gallerySuasana.appendChild(imgEl);
                        if(textSuasana) textSuasana.classList.add('hidden');
                        gallerySuasana.classList.remove('hidden');
                    }
                });
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }


    // === 1. PREVIEW SINGLE (Header) ===
    window.previewSingle = function(input, previewId) {
        const previewElement = document.getElementById(previewId);
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewElement.style.backgroundImage = `url(${e.target.result})`;
                previewElement.querySelector('.upload-text').classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    }

    // === 2. PREVIEW MULTIPLE (Menu & Suasana) ===
    window.previewMultiple = function(input, galleryId, textId) {
        const gallery = document.getElementById(galleryId);
        const textElement = document.getElementById(textId);
        const files = input.files;
        
        gallery.innerHTML = ''; 
        if (files.length > 0) {
            if(textElement) textElement.classList.add('hidden');
            gallery.classList.remove('hidden');
            
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'flex-shrink-0 w-20 h-20 rounded-lg object-cover border border-gray-200';
                    gallery.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        }
    }
</script>

</body>
</html>