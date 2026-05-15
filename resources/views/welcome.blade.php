<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lab Patrones - BovWeight CR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; }
        pre { white-space: pre-wrap; word-break: break-word; }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen">

<div class="max-w-5xl mx-auto px-6 py-10">

    <header class="border-b border-zinc-800 pb-6 mb-8">
        <h1 class="text-3xl font-bold">Lab — Catálogo de Patrones de Diseño</h1>
        <p class="text-zinc-400 mt-1">IF7100 · UCR Guanacaste · Prof. Alonso Chavarría · Estudiantes: David y Yuri</p>
        <p class="text-sm text-zinc-500 mt-3">
            Cada sección dispara un endpoint real del API. El resultado JSON aparece bajo el formulario.
        </p>
    </header>

    {{-- Factory --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-emerald-400">1 · Factory Method — Razas</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            <code>RazaFactory</code> mapea string → constructor con un <strong>array asociativo</strong>
            (no switch). Agregar <code>Angus</code> requirió un solo archivo nuevo + una línea en el constructor.
        </p>

        <div class="flex flex-wrap gap-2 mb-3">
            <a href="/api/razas" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">GET /api/razas</a>
            <a href="/api/razas/info?raza=brahman" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">GET info brahman</a>
            <a href="/api/razas/info?raza=nelore" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">GET info nelore</a>
            <a href="/api/razas/info?raza=angus" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">GET info angus</a>
        </div>

        <form data-form data-method="POST" data-url="/api/razas/estimar-peso"
              class="bg-zinc-900 rounded-lg p-4 space-y-3 border border-zinc-800">
            <div class="text-xs text-zinc-400 mb-1">POST /api/razas/estimar-peso — estima peso usando la fórmula propia de cada raza</div>
            <div class="grid grid-cols-3 gap-3">
                <select name="raza" class="bg-zinc-800 px-3 py-2 rounded text-sm">
                    <option value="brahman">brahman</option>
                    <option value="nelore">nelore</option>
                    <option value="angus">angus</option>
                </select>
                <input name="altura_cm" type="number" step="0.1" value="135" placeholder="altura_cm"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
                <input name="perimetro_cm" type="number" step="0.1" value="180" placeholder="perimetro_cm"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
            </div>
            <button class="bg-emerald-600 hover:bg-emerald-500 px-4 py-2 rounded text-sm font-medium">
                Estimar
            </button>
            <pre data-result class="text-xs text-emerald-300 bg-black/40 rounded p-3 mt-2 hidden"></pre>
        </form>
    </section>

    {{-- Repository --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-sky-400">2 · Repository — Reportes por Rancho</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            <code>ReporteService</code> depende de <code>IAnimalRepository</code>, no de Eloquent.
            En tests se usa <code>InMemoryAnimalRepository</code>; en producción, <code>EloquentAnimalRepository</code>.
        </p>

        <div class="flex flex-wrap gap-2">
            <a href="/api/ranchos/10/reporte/progreso" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">
                GET progreso rancho 10
            </a>
        </div>
        <p class="text-xs text-zinc-500 mt-2">
            (Devolverá lista vacía si la BD no tiene animales en ese rancho — eso es esperado.)
        </p>
    </section>

    {{-- Observer --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-fuchsia-400">3 · Observer — Sin endpoint directo</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            <code>RegistroPesoSubject</code> notifica a sus observadores
            (<code>NotificadorPropietario</code>, <code>RecalculadorICC</code>,
            <code>WebhookSenasa</code>, <code>AlertaSMS</code>) sin conocer las clases concretas.
            Se cubre con un test PHPUnit usando spies anónimos:
        </p>
        <pre class="text-xs text-zinc-300 bg-black/40 rounded p-3">php artisan test --filter=RegistroPesoSubjectTest</pre>
    </section>

    {{-- Strategy --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-rose-400">4 · Strategy — POST /api/estimaciones</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            3 algoritmos: <code>AlgoritmoYolov8</code>, <code>AlgoritmoRegresionLineal</code>,
            <code>AlgoritmoTablaReferencia</code>.
            <code>EstimadorPesoService</code> recibe la estrategia por constructor y conmuta al
            fallback si la primaria no está disponible.
        </p>

        <form data-form data-method="POST" data-url="/api/estimaciones"
              class="bg-zinc-900 rounded-lg p-4 space-y-3 border border-zinc-800">
            <div class="grid grid-cols-4 gap-3">
                <select name="metodo" class="bg-zinc-800 px-3 py-2 rounded text-sm">
                    <option value="tabla_referencia">tabla_referencia</option>
                    <option value="regresion_lineal">regresion_lineal</option>
                    <option value="yolov8">yolov8 (fallará sin Flask)</option>
                </select>
                <select name="raza" class="bg-zinc-800 px-3 py-2 rounded text-sm">
                    <option value="brahman">brahman</option>
                    <option value="nelore">nelore</option>
                    <option value="angus">angus</option>
                </select>
                <input name="edad_meses" type="number" value="24" placeholder="edad_meses"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
                <input name="perimetro_cm" type="number" step="0.1" value="180" placeholder="perimetro_cm (regresion)"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
                <input name="altura_cm" type="number" step="0.1" value="135" placeholder="altura_cm (regresion)"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm col-span-2">
            </div>
            <button class="bg-rose-600 hover:bg-rose-500 px-4 py-2 rounded text-sm font-medium">
                Estimar
            </button>
            <pre data-result class="text-xs text-rose-300 bg-black/40 rounded p-3 mt-2 hidden"></pre>
        </form>
    </section>

    <footer class="text-zinc-500 text-xs border-t border-zinc-800 pt-4 mt-12">
        Tests: <code>php artisan test</code> · Rutas: <code>php artisan route:list</code>
    </footer>

</div>

<script>
    document.querySelectorAll('form[data-form]').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const url = form.dataset.url;
            const method = form.dataset.method || 'POST';
            const result = form.querySelector('[data-result]');

            const payload = {};
            new FormData(form).forEach((v, k) => {
                if (k.endsWith('[]')) {
                    const key = k.slice(0, -2);
                    payload[key] ??= [];
                    payload[key].push(v);
                } else if (v === '' || v === null) {
                    return;
                } else if (form.querySelector(`[name="${k}"]`).type === 'number') {
                    payload[k] = Number(v);
                } else {
                    payload[k] = v;
                }
            });

            result.classList.remove('hidden');
            result.textContent = 'Enviando...';

            try {
                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const text = await res.text();
                try {
                    result.textContent = `HTTP ${res.status}\n` + JSON.stringify(JSON.parse(text), null, 2);
                } catch {
                    result.textContent = `HTTP ${res.status}\n` + text;
                }
            } catch (err) {
                result.textContent = 'Error: ' + err.message;
            }
        });
    });
</script>

</body>
</html>
