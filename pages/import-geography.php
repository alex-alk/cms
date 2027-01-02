<?php /*$scripts = ['script.js'];*/

$layout_title = 'Import geography';
$breadcrumbs = ['Geography', 'Countries', 'Import countries'];

require 'common/layout-begin.php'; ?>

<div class="flex items-center mb-6 card px-10">

    <div class="flex items-center color-primary" id="step1-indicator">
        <span  id="step1-indicator-circle" class="border shadow-[0_0_10px_rgba(114,124,245,0.2)] flex items-center justify-center w-8 h-8 border-2 rounded-full font-bold mr-2">
            <span id="step1-indicator-text">1</span>
        </span>
        <span class="font-bold uppercase text-xs tracking-wider">Data source</span>
    </div>
    <div class="flex-1 h-px mx-6 bg-gray-200" id="step1-line">
    </div>

    <div class="flex items-center text-gray-400" id="step2-indicator">
        <span  id="step2-indicator-circle" class="border shadow-[0_0_10px_rgba(114,124,245,0.2)] flex items-center justify-center w-8 h-8 border-2 rounded-full font-bold mr-2"
            style="----border-color:var(--color-primary)">
            <span id="step2-indicator-text">2</span>
        </span>
        <span class="font-bold uppercase text-xs tracking-wider">Fetch data</span>
    </div>
    <div class="flex-1 h-px mx-6 bg-gray-200" id="step2-line">
    </div>

    <div class="flex items-center text-gray-400" id="step3-indicator">
        <span  id="step3-indicator-circle" class="border shadow-[0_0_10px_rgba(114,124,245,0.2)] flex items-center justify-center w-8 h-8 border-2 rounded-full font-bold mr-2"
            style="----border-color:var(--color-primary)">
            <span id="step3-indicator-text">3</span>
        </span>
        <span class="font-bold uppercase text-xs tracking-wider">Download</span>
    </div>
    <div class="flex-1 h-px mx-6 bg-gray-200" id="step3-line">
    </div>

    <div class="flex items-center text-gray-400" id="step4-indicator">
        <span  id="step4-indicator-circle" class="border shadow-[0_0_10px_rgba(114,124,245,0.2)] flex items-center justify-center w-8 h-8 border-2 rounded-full font-bold mr-2"
            style="----border-color:var(--color-primary)">
            <span id="step4-indicator-text">4</span>
        </span>
        <span class="font-bold uppercase text-xs tracking-wider">Finish</span>
    </div>

</div>

<div class="card px-10">
    <div id=step1>
        <h4 class="card-title">Data provider configuration</h4>
        <hr>

        <div class="mb-6 max-w-fit">
            <label class="label">Select Tour Operator</label>
            <select placeholder="Email" class="select">
                <option value="a">Tui</option>
                <option value="a">Amara</option>
            </select>
        </div>

        <div class="flex justify-end pt-4">
            <button type="button" onclick="next()"
                class="btn btn-primary tracking-widest uppercase px-10 py-3 text-xs font-bold">Next step <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>

    <div id="step2" class="min-h flex items-center justify-center hidden" style="--min-h:80">
        <div class="text-center">
            <div
                class="w h bg bg-[#727cf5]/10 text rounded-full text-3xl mx-auto mb flex items-center justify-center"
                style="--color: #727cf5; --w:20; --h:20; --bg:#727cf51a; --mb:6">
                <i class="fa-solid fa-cloud-arrow-down"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb" style="--mb:2">Ready for Import</h3>
            <p class="text-gray-500 mb text-sm max-w-xs mx-auto" style="--mb:8">Countries, Regions and Cities will be downloaded and saved into the database.</p>
            <button onclick="startImport()"
                class="btn btn-primary tracking-widest uppercase px-10 py-3 text-xs font-bold">
                Launch the import <i class="fa-solid fa-play ml-2"></i>
            </button>
        </div>
    </div>

    <div class="flex flex-col items-center justify-center hidden" id="import-loading">
        <div class="relative mb"; style="--mb:8">
            <div class="w h border border-t rounded-full animate-spin"
                style="--w:24; --h:24; --border:4; --border-color: #f1f3fa; --border-t-color: #727cf5"></div>
            <div class="absolute inset flex items-center justify-center" style="--inset:0">
                <i class="fa-solid fa-cloud-download text text-2xl animate-bounce" style="--color:#727cf5"></i>
            </div>
        </div>

        <div class="text-center">
            <h2 class="text-xl font-bold text-gray-700 tracking-tight mb-2">Procesare Import</h2>
            <p class="text-sm text-gray-400 mt-2 italic font-semibold h-5">
                <i class="fa-solid fa-circle-notch fa-spin mr-1"></i><span  id="current-step-text">Descarcare date</span>
            </p>
        </div>

        <div class="mt text-center" style="--mt: 8">
            <div class="w h bg rounded-full overflow-hidden shadow-sm" style="--bg:#f1f3fa; --w:72; --h:1.5">
                <div id="progress-bar" class="bg h-full shadow-[0_0_10px_rgba(114,124,245,0.5)] transition-all duration-700 ease-out"
                    style="width: 50%; --bg:#727cf5"></div>
            </div>
            <div class="flex justify-between items-center mt" style="--mt:3">
                <span class="text font-black uppercase tracking-widest" style="--font-size:10px; color: #727cf5" id="progress-value">0% Completed</span>
                <span class="text font-bold text-gray-400 uppercase tracking-widest" style="--font-size:10px">Sesiune: #12345</span>
            </div>
        </div>
    </div>

    <div id="import-success" class="text-center animate-in fade-in zoom-in duration-300 hidden">
        <div
            class="w h bg bg-[#0acf97]/10 text rounded-full flex items-center justify-center text-3xl mx-auto mb-6"
            style="--w:20; --h:20; --bg:#0acf971a; --color: #0acf97; --mb:6">
            <i class="fa-solid fa-check-double"></i>
        </div>
        <h2 class="text-xl font-bold text-gray-700 mb" style="-mb:2">Import Finished!</h2>
        <p class="text-gray-500 mb text-sm" style="--mb:8">Datele au fost încărcate în tabelele temporare și sunt gata de mapare.</p>
        <button @click="emit('next')"
            class="btn btn-primary tracking-widest uppercase px-10 py-3 text-xs font-bold">
            Mergi la Bulk Management <i class="fa-solid fa-arrow-right ml-2"></i>
        </button>
    </div>



</div>


<?php require 'common/layout-end.php'; ?>

<script>


function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

// const steps = [
//     { p: 15, t: "Stabilire conexiune securizată API..." },
//     { p: 30, t: "Descărcare pachete date (XML/JSON)..." },
//     { p: 75, t: "Sincronizare cu tabelele de tranzit..." },
//     { p: 90, t: "Verificare integritate legături ISO..." },
//     { p: 100, t: "Proces finalizat cu succes!" }
// ];

const step1 = document.getElementById('step1');
const step1_indicator = document.getElementById('step1-indicator');
const step1_indicator_circle = document.getElementById('step1-indicator-circle');
const step1_indicator_text = document.getElementById('step1-indicator-text');
const step1_line = document.getElementById('step1-line');

const step2 = document.getElementById('step2');
const step2_indicator = document.getElementById('step2-indicator');
const step2_indicator_circle = document.getElementById('step2-indicator-circle');
const step2_indicator_text = document.getElementById('step2-indicator-text');
const step2_line = document.getElementById('step2-line');

const step3 = document.getElementById('step3');
const step3_indicator = document.getElementById('step3-indicator');
const step3_indicator_circle = document.getElementById('step3-indicator-circle');
const step3_indicator_text = document.getElementById('step3-indicator-text');
const step3_line = document.getElementById('step3-line');

const step4_indicator = document.getElementById('step4-indicator');
const step4_indicator_circle = document.getElementById('step4-indicator-circle');
const step4_indicator_text = document.getElementById('step4-indicator-text');

const progressBar = document.getElementById('progress-bar');
const stepText = document.getElementById('current-step-text');
const progressValue = document.getElementById('progress-value');

function next() {
    step1.classList.toggle('hidden'); 
    step2.classList.toggle('hidden');

    step1_indicator.classList.remove('color-primary');
    step1_indicator.classList.add('color-success');
    step1_indicator_circle.classList.add('bg-success/10');

    step1_indicator_text.innerHTML= '<i class="fa-solid fa-check text-sm"></i>';
    step1_line.classList.remove('bg-gray-200');
    step1_line.classList.add('bg-success');

    step2_indicator.classList.remove('text-gray-400');
    step2_indicator.classList.add('color-primary');
}

const startImport = async () => {
    const loading = document.getElementById('import-loading');
    const success = document.getElementById('import-success');
    
    loading.classList.toggle('hidden');
    step2.classList.toggle('hidden');

    step2_indicator.classList.remove('color-primary');
    step2_indicator.classList.add('color-success');
    step2_indicator_circle.classList.add('bg-success/10');
    step2_indicator_text.innerHTML= '<i class="fa-solid fa-check text-sm"></i>';
    step2_line.classList.remove('bg-gray-200');
    step2_line.classList.add('bg-success');

    step3_indicator.classList.remove('text-gray-400');
    step3_indicator.classList.add('color-primary');


    stepText.textContent = "Conectare la touroperator...";
    progressBar.style.width = `${80}%`;
    progressValue.textContent = `${80}% Completed`;

    for (let i = 0; i <= 100; i = i + 20) {
        stepText.textContent = "Conectare la touroperator... " + i;
        progressBar.style.width = `${i}%`;
        progressValue.textContent = `${i}% Completed`;
        await sleep(1000);
    }



    // let isFinished = false;
    // const response = null;
    // const result = null;

    // response = await fetch('/import-geography', {
    //     method: 'POST',
    //     headers: {
    //         'Content-Type': 'application/json'
    //     },
    //     body: JSON.stringify({
    //         provider: 'amara',
    //         csrf: "<?= csrf_token() ?>"
    //     })
    // });
    // result = await response.json();

    //isFinished = true;
    
    
    // step 2


    // step 3
    //stepText.textContent = "Sincronizare cu tabelele de tranzit..."





    //document.getElementById('session-id').textContent = sessionId;

    // for (const step of steps) {
    //     const delay = Math.floor(Math.random() * 1000) + 100000;

    //     await sleep(delay);

    //     document.getElementById('progress-bar').style.width = `${step.p}%`;
    //     document.getElementById('progress-value').textContent = step.p;
    //     document.getElementById('current-step-text').textContent = step.t;
    // }

    step3_indicator.classList.remove('color-primary');
    step3_indicator.classList.add('color-success');
    step3_indicator_circle.classList.add('bg-success/10');
    step3_indicator_text.innerHTML= '<i class="fa-solid fa-check text-sm"></i>';
    step3_line.classList.remove('bg-gray-200');
    step3_line.classList.add('bg-success');

    step4_indicator.classList.remove('text-gray-400');
    step4_indicator.classList.add('color-success');
    step4_indicator_circle.classList.add('bg-success/10');
    step4_indicator_text.innerHTML= '<i class="fa-solid fa-check text-sm"></i>';

    loading.classList.toggle('hidden');
    success.classList.toggle('hidden');
};

</script>