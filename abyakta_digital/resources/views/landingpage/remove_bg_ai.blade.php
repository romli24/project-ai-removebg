@extends('landingpage.layouts.app')

@section('content')

<style>
    .result-wrapper{
    display:flex;
    gap:20px;
    margin-top:30px;
    flex-wrap:wrap;
}

.image-card{
    flex:1;
    min-width:300px;
    background:#ffffff;
    border-radius:16px;
    padding:20px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
}

.image-card h3{
    margin-bottom:15px;
    text-align:center;
}
/*
.preview-wrapper{
    background:#ffffff;
    border-radius:12px;
    padding:10px;
    transition:.3s;
} */

.preview-wrapper{
    position:relative;
    overflow:hidden;
    border-radius:15px;
}

#templateBackground{
    position:absolute;
    inset:0;
    background-size:cover;
    background-position:center;
    z-index:1;
}

#preview{
    position:relative;
    z-index:2;
}

.preview-image{
    width:100%;
    border-radius:12px;
    border:1px solid #eee;
}

.image-info{
    margin-top:25px;
    background:#f8f9fa;
    padding:20px;
    border-radius:12px;
}

.image-info p{
    margin-bottom:10px;
}

.download-actions{
    display:flex;
    gap:15px;
    justify-content:center;
    margin-top:20px;
    flex-wrap:wrap;
}

.btn-download-1{
    border:none;
    cursor:pointer;
    padding:12px 24px;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    color:white;
    text-decoration:none;
    display:inline-block;

    background:linear-gradient(
        135deg,
        #2196f3,
        #1976d2
    );

    transition:all .3s ease;

    box-shadow:
        0 8px 20px rgba(
            33,
            150,
            243,
            .25
        );
}

.btn-download-1:hover{
    transform:
        translateY(-3px);

    box-shadow:
        0 12px 25px rgba(
            33,
            150,
            243,
            .35
        );
}

.btn-download-1:active{
    transform:
        scale(.98);
}

.btn-download-2{
    border:none;
    cursor:pointer;
    padding:12px 24px;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    color:white;
    background:linear-gradient(
        135deg,
        #ff9800,
        #ff5722
    );
    transition:all .3s ease;
    box-shadow:
        0 8px 20px rgba(
            255,
            87,
            34,
            .25
        );
}

.btn-download-2:hover{
    transform:
        translateY(-3px);
    box-shadow:
        0 12px 25px rgba(
            255,
            87,
            34,
            .35
        );
}

.btn-download-2:active{
    transform:
        scale(.98);
}


// PROCESSING
.processing-box{
    display:flex;
    gap:30px;
    margin-top:30px;
    padding:25px;
    background:#fff;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    flex-wrap:wrap;
}

.processing-preview{
    width:280px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}

.ai-animation{
    text-align:center;
}

.spinner{
    width:70px;
    height:70px;
    border:6px solid #e5e7eb;
    border-top:6px solid #4f46e5;
    border-radius:50%;
    animation:spin 1s linear infinite;
    margin:auto;
}

@keyframes spin{
    100%{
        transform:rotate(360deg);
    }
}

.processing-left{
    flex:1;
    min-width:250px;
}

.processing-right{
    flex:1;
    min-width:300px;
}

.processing-preview{
    width:100%;
    border-radius:15px;
}

.progress-container{
    width:100%;
    height:18px;
    background:#e5e7eb;
    border-radius:30px;
    overflow:hidden;
    margin-top:20px;
}

.progress-bar{
    width:0%;
    height:100%;
    background:#4f46e5;
    transition:all .5s ease;
}

.progress-percent{
    margin-top:10px;
    font-weight:bold;
    font-size:18px;
}

.timeline{
    margin-top:25px;
}

.timeline-item{
    margin-bottom:12px;
    font-size:15px;
    transition:.3s;
}

.timeline-item.active{
    color:#4f46e5;
    font-weight:bold;
}

.timeline-item.done{
    color:#16a34a;
    font-weight:bold;
}

// BACKGROUND SELECTOR
.bg-selector{
    margin-top:25px;
    text-align:center;
}

.color-options{
    display:flex;
    justify-content:center;
    gap:10px;
    flex-wrap:wrap;
    margin-top:15px;
}

.bg-btn{
    width:55px;
    height:55px;
    border:none;
    cursor:pointer;
    border-radius:50%;
    font-size:22px;
    transition:.3s;
}

.bg-btn:hover{
    transform:scale(1.1);
}

// TEMPLATE
.template-section{
    margin-top:30px;
}

.template-grid{
    display:grid;
    grid-template-columns:
        repeat(auto-fit,minmax(150px,1fr));
    gap:15px;
    margin-top:15px;
}

.template-item{
    width:100%;
    height:120px;
    object-fit:cover;
    border-radius:12px;
    cursor:pointer;
    transition:.3s;
}

.template-item:hover{
    transform:scale(1.05);
}
</style>

{{-- UPLOAD --}}
<section class="upload-section" id="upload-section">

  <div class="upload-container" style="margin-top: 30px">

    <h2 class="upload-title">Upload Gambar Kamu</h2>
    <p class="upload-desc">Seret & lepas gambar atau klik untuk memilih file</p>

   <div class="mode-wrapper">
    <label for="mode" class="mode-label">Pilih Metode Remove</label>

    <select id="mode" class="mode-select">
        <option value="">-- Pilih Metode --</option>
        <option value="basic">Basic (Cepat)</option>
        <option value="grabcut">GrabCut (Lebih Rapi)</option>
        <option value="ai">AI (Paling Akurat)</option>
    </select>

    <p id="modeError" class="mode-error"></p>
    </div>

    <!-- UPLOAD AREA -->
    <div class="upload-zone" id="uploadZone">
      <input type="file" id="fileInput" hidden accept="image/*">

      <div class="upload-icon">🖼</div>
      <p><strong>Seret & Lepas gambarmu di sini</strong><br>atau klik untuk memilih file</p>

      <div class="upload-formats">
        <span class="fmt-tag">PNG</span>
        <span class="fmt-tag">JPG</span>
        <span class="fmt-tag">WEBP</span>
        <span class="fmt-tag">HEIC</span>
      </div>
    </div>

    <!-- LOADING -->
    <p id="loading" class="loading-text"></p>
    <p id="errorMsg" style="color:red; margin-top:10px;"></p>

    <!-- PROCESSING -->
    <div id="processingBox" class="processing-box" style="display:none;">

        <div class="processing-left">
            <img id="processingPreview" class="processing-preview">
        </div>

        <div class="processing-right">

            <h3>🤖 AI Sedang Memproses Gambar</h3>

             <p id="processStatus">
                Mengunggah gambar...
            </p>

            <div class="progress-container">
                <div id="progressBar" class="progress-bar"></div>
            </div>

            <div id="progressPercent" class="progress-percent">
                0%
            </div>

            <div class="timeline">

                <div id="step1" class="timeline-item">
                    ○ Upload Gambar
                </div>

                <div id="step2" class="timeline-item">
                    ○ Analisis Objek
                </div>

                <div id="step3" class="timeline-item">
                    ○ Remove Background
                </div>

                <div id="step4" class="timeline-item">
                    ○ Generate PNG
                </div>

                <div id="step5" class="timeline-item">
                    ○ Selesai
                </div>

            </div>

        </div>

    </div>

    <!-- RESULT -->
    <div class="result-wrapper" id="resultBox" style="display:none;">

        <div class="image-card">
            <h3>📷 Gambar Asli</h3>
            <img id="originalPreview" class="preview-image">
        </div>

        <div class="image-card">
            <h3>✨ Hasil Remove Background</h3>
            <div id="previewWrapper" class="preview-wrapper">
                <div id="templateBackground"></div>
                <img id="preview" class="preview-image">
            </div>
        </div>

    </div>

    <!-- INFO FILE -->
    <div id="imageInfo" class="image-info" style="display:none;">

        <div class="bg-selector">

            <h3>🎨 Ganti Background</h3>

            <div class="color-options">

                <button class="bg-btn" data-color="#ffffff">⚪</button>

                <button class="bg-btn" data-color="#000000">⚫</button>

                <button class="bg-btn" data-color="#2563eb">🔵</button>

                <button class="bg-btn" data-color="#16a34a">🟢</button>

                <button class="bg-btn" data-color="#dc2626">🔴</button>

                <button class="bg-btn" data-color="#eab308">🟡</button>

            </div>

        </div>

        <div class="template-section">

            <h3>🖼 Template Background</h3>
            <div class="template-grid">
                <img src="{{ asset('backgrounds/office.jpg') }}"
                    class="template-item"
                    data-bg="{{ asset('backgrounds/office.jpg') }}">

                <img src="{{ asset('backgrounds/beach.jpg') }}"
                    class="template-item"
                    data-bg="{{ asset('backgrounds/beach.jpg') }}">

                <img src="{{ asset('backgrounds/sunset.jpg') }}"
                    class="template-item"
                    data-bg="{{ asset('backgrounds/sunset.jpg') }}">

                <img src="{{ asset('backgrounds/sunrise.jpg') }}"
                    class="template-item"
                    data-bg="{{ asset('backgrounds/sunrise.jpg') }}">

                <img src="{{ asset('backgrounds/library.jpg') }}"
                    class="template-item"
                    data-bg="{{ asset('backgrounds/library.jpg') }}">
            </div>

        </div>

        <p>
            <strong>📄 Nama File :</strong>
            <span id="infoName"></span>
        </p>

        <p>
            <strong>📦 Ukuran :</strong>
            <span id="infoSize"></span>
        </p>

        <p>
            <strong>📐 Resolusi :</strong>
            <span id="infoResolution"></span>
        </p>

        <p>
            <strong>⚙️ Metode :</strong>
            <span id="infoMethod"></span>
        </p>

    </div>

    <div class="download-actions">
        <a id="downloadBtn" class="btn-download-1" download>
            🖼 Download Hasil tanpa Background
        </a>

        <button id="downloadJpgBtn" class="btn-download-2">
            📸 Download Hasil dengan Background
        </button>
    </div>

  </div>

</section>

@endsection

<script>
    function validateMode() {
        const modeSelect = document.getElementById('mode');
        const modeError = document.getElementById('modeError');

        if (!modeSelect.value) {
            modeError.innerText = "⚠️ Silakan pilih metode terlebih dahulu!";
            modeSelect.classList.add('error');
            return false;
        }

        modeError.innerText = "";
        modeSelect.classList.remove('error');
        return true;
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const uploadZone = document.getElementById('uploadZone');
        const fileInput = document.getElementById('fileInput');

        const previewWrapper = document.getElementById('previewWrapper');
        const preview = document.getElementById('preview');
        const originalPreview = document.getElementById('originalPreview');
        const templateBackground = document.getElementById('templateBackground');

        const resultBox = document.getElementById('resultBox');

        const loadingText = document.getElementById('loading');

        const downloadBtn = document.getElementById('downloadBtn');
        const downloadJpgBtn = document.getElementById('downloadJpgBtn');
        let selectedBackgroundType = null;
        let selectedBackgroundValue = null;

        let originalFileName = '';

        const errorMsg = document.getElementById('errorMsg');

        const processingBox =
        document.getElementById('processingBox');

        const processingPreview =
        document.getElementById('processingPreview');

        const processStatus =
        document.getElementById('processStatus');

        const progressBar =
        document.getElementById('progressBar');

        const progressPercent =
        document.getElementById('progressPercent');

        const step1 =
        document.getElementById('step1');

        const step2 =
        document.getElementById('step2');

        const step3 =
        document.getElementById('step3');

        const step4 =
        document.getElementById('step4');

        const step5 =
        document.getElementById('step5');

        const allowedTypes = [
            'image/png',
            'image/jpeg',
            'image/webp',
            'image/heic'
        ];

        // BACKGROUND COLOR SELECTOR
        document
        .querySelectorAll('.bg-btn')
        .forEach(button => {

            button.addEventListener('click', function(){

                const color =
                this.dataset.color;

                selectedBackgroundType =
                'color';

                selectedBackgroundValue =
                color;

                templateBackground.style.backgroundImage =
                'none';

                previewWrapper.style.background =
                color;

            });

        });

        // TEMPLATE BACKGROUND SELECTOR
        document
        .querySelectorAll('.template-item')
        .forEach(item => {

            item.addEventListener(
            'click',
            function(){

                selectedBackgroundType =
                'template';

                selectedBackgroundValue =
                this.dataset.bg;

                previewWrapper.style.background =
                'transparent';

                templateBackground.style.backgroundImage =
                `url('${this.dataset.bg}')`;

            });

        });

        function validateFile(file) {

            if (!file) return false;

            if (!allowedTypes.includes(file.type)) {

                errorMsg.innerText = "Format tidak didukung!";

                return false;
            }

            errorMsg.innerText = "";

            return true;
        }

        uploadZone.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', () => {

            const file = fileInput.files[0];

            if (!validateFile(file)) return;

            handleFile(file);
        });

        uploadZone.addEventListener('dragover', (e) => {

            e.preventDefault();

            uploadZone.classList.add('dragover');
        });

        uploadZone.addEventListener('dragleave', () => {

            uploadZone.classList.remove('dragover');
        });

        uploadZone.addEventListener('drop', (e) => {

            e.preventDefault();

            uploadZone.classList.remove('dragover');

            const file = e.dataTransfer.files[0];

            if (!validateFile(file)) return;

            handleFile(file);
        });

        function updateProgress(percent){

            progressBar.style.width =
                percent + "%";

            progressPercent.innerText =
                percent + "%";
        }

        function activateStep(step){

            step.classList.add('active');
        }

        function completeStep(step, text){

            step.classList.remove('active');

            step.classList.add('done');

            step.innerHTML = "✓ " + text;
        }

        async function handleFile(file) {

            originalFileName = file.name.replace(/\.[^/.]+$/, "");

            processingPreview.src =
            URL.createObjectURL(file);
            processingBox.style.display = 'flex';
            resultBox.style.display = 'none';

            if (!validateMode()) return;

            processingPreview.src =
            URL.createObjectURL(file);

            processingBox.style.display = "flex";

            resultBox.style.display = "none";

            updateProgress(0);

            step1.innerHTML = "○ Upload Gambar";
            step2.innerHTML = "○ Analisis Objek";
            step3.innerHTML = "○ Remove Background";
            step4.innerHTML = "○ Generate PNG";
            step5.innerHTML = "○ Selesai";

            [
            step1,
            step2,
            step3,
            step4,
            step5
            ].forEach(step => {

                step.classList.remove(
                    'done',
                    'active'
                );
            });

            const mode = document.getElementById('mode').value;

            // PREVIEW GAMBAR ASLI
            const reader = new FileReader();

            reader.onload = function(e) {

                originalPreview.src = e.target.result;
            };

            reader.readAsDataURL(file);

            // INFO FILE
            document.getElementById('infoName').innerText =
                file.name;

            document.getElementById('infoSize').innerText =
                (file.size / 1024 / 1024).toFixed(2) + ' MB';

            document.getElementById('infoMethod').innerText =
                mode.toUpperCase();

            // RESOLUSI
            const tempImg = new Image();

            tempImg.onload = function() {

                document.getElementById('infoResolution').innerText =
                    tempImg.width + ' x ' + tempImg.height;
            };

            tempImg.src = URL.createObjectURL(file);

            document.getElementById('imageInfo').style.display = 'block';

            let formData = new FormData();

            formData.append('image', file);
            formData.append('mode', mode);

            loadingText.innerText = "⏳ Processing AI...";

            try {

                processStatus.innerText =
                '📤 Mengunggah gambar...';

                setTimeout(() => {
                    processStatus.innerText =
                    '🧠 Menganalisis objek...';
                }, 1000);

                setTimeout(() => {
                    processStatus.innerText =
                    '✂️ Menghapus background...';
                }, 2500);

                setTimeout(() => {
                    processStatus.innerText =
                    '🖼️ Membuat gambar transparan...';
                }, 4000);

                activateStep(step1);

                setTimeout(() => {

                    completeStep(
                        step1,
                        "Upload Gambar"
                    );

                    activateStep(step2);

                    updateProgress(25);

                }, 800);

                setTimeout(() => {

                    completeStep(
                        step2,
                        "Analisis Objek"
                    );

                    activateStep(step3);

                    updateProgress(50);

                }, 1800);

                setTimeout(() => {

                    completeStep(
                        step3,
                        "Remove Background"
                    );

                    activateStep(step4);

                    updateProgress(75);

                }, 3000);

                let response = await fetch('/remove-bg', {

                    method: 'POST',

                    headers: {
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .content
                    },

                    body: formData
                });

                let data = await response.json();

                console.log(data);

                if (data.image) {

                    processingBox.style.display = 'none';
                    resultBox.style.display = 'flex';

                    preview.src =
                        data.image +
                        '?t=' +
                        new Date().getTime();

                    completeStep(
                        step4,
                        "Generate PNG"
                    );

                    activateStep(step5);

                    updateProgress(100);

                    setTimeout(() => {

                        completeStep(
                            step5,
                            "Selesai"
                        );

                        processingBox.style.display =
                            "none";

                        resultBox.style.display =
                            "flex";

                    }, 700);

                    resultBox.style.display = 'flex';

                    downloadBtn.href = data.image;

                    loadingText.innerText =
                        '✅ Background berhasil dihapus';

                } else {

                    loadingText.innerText =
                        '❌ Gagal memproses gambar';
                }

            } catch (error) {

                console.error(error);

                loadingText.innerText =
                    '❌ ' + error.message;

                errorMsg.innerText =
                    error.message;

            }
        }

        downloadJpgBtn.addEventListener(
        'click',
        async function(){

            if(!selectedBackgroundType){

                alert(
                'Pilih background terlebih dahulu'
                );

                return;
            }

            const canvas =
            document.createElement('canvas');

            const ctx =
            canvas.getContext('2d');

            const foreground =
            document.getElementById('preview');

            if(!foreground.src){
                alert(
                    'Belum ada hasil gambar'
                );
                return;
            }

            canvas.width =
            foreground.naturalWidth;

            canvas.height =
            foreground.naturalHeight;

            if(
                selectedBackgroundType ===
                'color'
            ){

                ctx.fillStyle =
                selectedBackgroundValue;

                ctx.fillRect(
                    0,
                    0,
                    canvas.width,
                    canvas.height
                );
            }

            if(
                selectedBackgroundType ===
                'template'
            ){

                const bg =
                new Image();

                bg.crossOrigin =
                "anonymous";

                bg.src =
                selectedBackgroundValue;

                await new Promise(
                    resolve => {
                        bg.onload =
                        resolve;
                    }
                );

                ctx.drawImage(
                    bg,
                    0,
                    0,
                    canvas.width,
                    canvas.height
                );
            }

            ctx.drawImage(
                foreground,
                0,
                0,
                canvas.width,
                canvas.height
            );

            const link =
            document.createElement('a');

            link.href =
            canvas.toDataURL(
                'image/jpeg',
                1
            );

            link.download =
            originalFileName +
            '_background.jpg';

            link.click();

        });
    });
</script>
<script>
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });

    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });
</script>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const trigger = sessionStorage.getItem('triggerUpload');
        const fileInput = document.getElementById('fileInput');

        if (trigger === 'true') {
            sessionStorage.removeItem('triggerUpload');

            setTimeout(() => {
                fileInput.click(); // ⚠️ sering diblok
            }, 500);
        }
    });
</script>
