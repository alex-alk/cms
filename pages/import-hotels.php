<?php /*$scripts = ['script.js'];*/

$layout_title = 'Import countries';
$breadcrumbs = ['Geography', 'Countries', 'Import countries'];

require 'common/layout-begin.php'; ?>

<div class="flex items-center mb-6 card px-10">
    <div class="flex items-center tracking-wide" :class="[
        step.completed ? 'text-[#0acf97]' :
          (step.active ? 'text-(--color-primary)' : 'text-gray-400')
      ]">
        <span :class="[
          step.completed ? 'bg-[#0acf97]/10' :
            (step.active ? 'border-(--color-primary) shadow-[0_0_10px_rgba(114,124,245,0.2)]' : 'border-gray-200')
        ]" class="flex items-center justify-center w-8 h-8 border-2 rounded-full font-bold mr-2 ">
            <i v-if="step.completed" class="fa-solid fa-check text-sm"></i>
            <span v-else>
                1
            </span>
        </span>
        <span class="font-bold uppercase text-xs tracking-wider">Pas</span>
    </div>
    <div v-if="index + 1 !== 4" class="flex-1 h-px mx-6" :class="[step.completed ? 'bg-[#0acf97]' : 'bg-gray-200']">
    </div>
</div>


<div class="card flex-1 gap-6 px-10">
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
            <button type="button" onclick="step1.classList.toggle('hidden'); step2.classList.toggle('hidden')"
                class="btn btn-primary font-bold py-3 px-10 rounded flex items-center gap-2 uppercase text-xs tracking-widest">
                Next step <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </div>

    <div class="text-center hidden" id="step2">
        <div
            class="w-20 h-20 bg-[#727cf5]/10 text-[#727cf5] rounded-full flex items-center justify-center text-3xl mx-auto mb-6">
            <i class="fa-solid fa-cloud-arrow-down"></i>
        </div>
        <h2 class="text-xl font-bold text-gray-700 mb-2">Pregătit pentru Import</h2>
        <p class="text-gray-500 mb-8 text-sm max-w-xs mx-auto">Datele vor fi descărcate și stocate în tabelele de tranzit
            pentru validare.</p>
        <button onclick="startImport()"
            class="btn-primary text-white font-bold py-3 px-10 rounded shadow-lg shadow-blue-100 uppercase text-xs tracking-widest transition-all">
            Lansează Importul <i class="fa-solid fa-play ml-2"></i>
        </button>
    </div>

    <div class="flex flex-col items-center justify-center hidden" id="import-loading">
        <div class="relative mb-8">
            <div class="w-24 h-24 border-4 border-[#f1f3fa] border-t-[#727cf5] rounded-full animate-spin"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <i class="fa-solid fa-cloud-download text-[#727cf5] text-2xl animate-bounce"></i>
            </div>
        </div>

        <div class="text-center">
            <h2 class="text-xl font-bold text-gray-700 tracking-tight">Procesare Import</h2>
            <p class="text-sm text-gray-400 mt-2 italic font-semibold h-5">
                <i class="fa-solid fa-circle-notch fa-spin mr-1" id="current-step-text"></i> {{ currentStepText }}
            </p>
        </div>

        <div class="mt-8 text-center">
            <div class="w-72 h-1.5 bg-[#f1f3fa] rounded-full overflow-hidden shadow-sm">
                <div id="progress-bar" class="bg-[#727cf5] h-full shadow-[0_0_10px_rgba(114,124,245,0.5)] transition-all duration-700 ease-out"
                    :style="{ width: `${progress}%` }"></div>
            </div>
            <div class="flex justify-between items-center mt-3">
                <span class="text-[10px] font-black text-[#727cf5] uppercase tracking-widest" id="progress-value">{{ progress }}% Completat</span>
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sesiune: #{{ sessionId }}</span>
            </div>
        </div>
    </div>

    <div id="import-success" class="text-center animate-in fade-in zoom-in duration-300 hidden">
        <div
            class="w-20 h-20 bg-[#0acf97]/10 text-[#0acf97] rounded-full flex items-center justify-center text-3xl mx-auto mb-6">
            <i class="fa-solid fa-check-double"></i>
        </div>
        <h2 class="text-xl font-bold text-gray-700 mb-2">Import Finalizat!</h2>
        <p class="text-gray-500 mb-8 text-sm">Datele au fost încărcate în tabelele temporare și sunt gata de mapare.</p>
        <button @click="emit('next')"
            class="btn-primary text-white font-bold py-3 px-10 rounded shadow-lg shadow-blue-100 uppercase text-xs tracking-widest transition-all">
            Mergi la Bulk Management <i class="fa-solid fa-arrow-right ml-2"></i>
        </button>
    </div>



</div>


<?php require 'common/layout-end.php'; ?>

<script>

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

const steps = [
    { p: 15, t: "Stabilire conexiune securizată API..." },
    { p: 30, t: "Descărcare pachete date (XML/JSON)..." },
    { p: 75, t: "Sincronizare cu tabelele de tranzit..." },
    { p: 90, t: "Verificare integritate legături ISO..." },
    { p: 100, t: "Proces finalizat cu succes!" }
];

const startImport = async () => {
    const loading = document.getElementById('import-loading');
    const success = document.getElementById('import-success');
    const step2 = document.getElementById('step2');

    const stepText = document.getElementById('current-step-text');
    const progressBar = document.getElementById('progress-bar');
    const progressValue = document.getElementById('progress-value');

    loading.classList.toggle('hidden');
    step2.classList.toggle('hidden');

    // step 1
    // stepText.textContent = "Stabilire conexiune securizată API...";
    // await fetch(
    //     '/to?function=check_connection&provider=tui'
    // );

    // const result = await response.json();

    // step 2
    stepText.textContent = "Descărcare pachete date (XML/JSON)...";
    const response = await fetch('/import-hotels', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            provider: 'amara',
            csrf: "<?= csrf_token() ?>"
        })
    });

    result = await response.json();

    // step 3
    stepText.textContent = "Sincronizare cu tabelele de tranzit..."





    //document.getElementById('session-id').textContent = sessionId;

    for (const step of steps) {
        const delay = Math.floor(Math.random() * 1000) + 1000;

        await sleep(delay);

        document.getElementById('progress-bar').style.width = `${step.p}%`;
        document.getElementById('progress-value').textContent = step.p;
        document.getElementById('current-step-text').textContent = step.t;
    }

    loading.classList.toggle('hidden');
    success.classList.toggle('hidden');
};

</script>