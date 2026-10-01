    <!-- Upload Foto -->
    <section class="page-section" id="page-upload-foto">
     <h2 data-template-id="upload-title" class="canva-text font-bold mb-6 mt-3" style="color: rgb(30, 64, 175); font-weight: 700; font-style: normal; font-size: 24px;">Upload Foto Profil</h2>
     <div class="max-w-md">
      <div id="upload-preview" class="mb-4 hidden flex flex-col items-center animate-fade-in">
       <img id="preview-img" class="w-32 h-32 rounded-full object-cover border-4 border-blue-100 mb-2 shadow-md" src="">
       <p class="text-sm text-gray-500 font-medium">Preview Foto</p>
      </div>
      <div class="border-2 border-dashed border-gray-300 rounded-2xl p-12 text-center hover:border-blue-400 transition-colors duration-200">
       <i data-lucide="upload" class="w-12 h-12 mx-auto mb-4 text-gray-400"></i>
       <p data-template-id="upload-desc" class="canva-text mb-4" style="color: rgb(71, 85, 105); font-weight: 400; font-style: normal; font-size: 16px;">Pilih foto dari perangkat Anda (JPG, PNG - Maksimal 2 MB)</p>
       <input type="file" id="file-input" accept="image/*" class="hidden"> 
       <button data-template-id="btn-pilih-foto" class="canva-button px-6 py-2.5 rounded-xl font-medium shadow-sm hover:shadow-md transition-shadow duration-200" type="button" onclick="document.getElementById('file-input').click()" style="background: rgb(37, 99, 235); color: rgb(255, 255, 255); font-weight: 600; font-style: normal; font-size: 16px;">Pilih Foto</button>
       <p id="upload-status" class="mt-4 font-semibold text-sm hidden"></p>
      </div>
     </div>
    </section>
