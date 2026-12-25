// Check-in page: send each code with fetch (no page reload) and read QR codes from the camera.
// Without JavaScript the form still posts normally and the page shows the result after a reload.
import QrScanner from 'qr-scanner';

const door = document.querySelector('[data-door]');

if (door) {
    const form = door.querySelector('[data-form]');
    const input = form.querySelector('input[name="code"]');
    const result = door.querySelector('[data-result]');
    const count = document.querySelector('[data-count]');
    const token = form.querySelector('input[name="_token"]').value;

    let busy = false;
    let lastCode = '';
    let lastAt = 0;

    const show = (state, message, detail) => {
        result.hidden = false;
        result.dataset.state = state;
        result.querySelector('[data-message]').textContent = message;
        result.querySelector('[data-detail]').textContent = detail;
    };

    // What went wrong decides what the person at the door should do next.
    const problem = (error) => {
        if ([401, 419].includes(error.status)) return door.dataset.sessionError;
        if (error.status === 429) return door.dataset.busyError;
        return error.status ? door.dataset.serverError : door.dataset.networkError;
    };

    async function check(code, typed = false) {
        code = code.trim();
        // The camera sees the same QR many times a second: ignore repeats for a few seconds.
        if (!code || busy || (code === lastCode && Date.now() - lastAt < 3000)) return;

        busy = true;
        lastCode = code;
        lastAt = Date.now();

        try {
            const response = await fetch(door.dataset.url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ code }),
                signal: AbortSignal.timeout(15_000), // a queue is waiting: say so instead of hanging
            });

            if (!response.ok) throw Object.assign(new Error('check-in failed'), { status: response.status });

            const data = await response.json();
            const detail = [data.type, data.holder, data.code].filter(Boolean).join(' · ');

            show(data.result, data.message, detail);
            count.textContent = `${data.counts.in} / ${data.counts.total}`;
            if (navigator.vibrate) navigator.vibrate(data.result === 'admitted' ? 80 : [80, 60, 80]);

            input.value = '';
        } catch (error) {
            show('error', problem(error), code);
            if (navigator.vibrate) navigator.vibrate([80, 60, 80]);
        } finally {
            busy = false;
            // Only after typing: focusing opens the phone's keyboard, which would cover the camera.
            if (typed) input.focus({ preventScroll: true });
        }
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        check(input.value, true);
    });

    // Camera scanning, only where the browser can reach a camera (https or localhost).
    QrScanner.hasCamera().then((hasCamera) => {
        if (!hasCamera) return;

        const box = door.querySelector('[data-camera]');
        const video = box.querySelector('[data-video]');
        const toggle = box.querySelector('[data-camera-toggle]');
        const scanner = new QrScanner(video, (scan) => check(scan.data), {
            preferredCamera: 'environment',
            highlightScanRegion: true,
            maxScansPerSecond: 5,
        });
        let running = false;

        box.hidden = false;
        video.hidden = true;

        toggle.addEventListener('click', async () => {
            if (running) {
                scanner.stop();
                running = false;
                video.hidden = true;
                toggle.textContent = toggle.dataset.start;
                return;
            }

            try {
                video.hidden = false;
                await scanner.start();
                running = true;
                toggle.textContent = toggle.dataset.stop;
            } catch {
                video.hidden = true;
                show('error', door.dataset.cameraError, '');
            }
        });
    });
}
