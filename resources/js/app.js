document.querySelectorAll('[data-account-menu]').forEach((menu) => {
    const trigger = menu.querySelector('[data-account-menu-trigger]');
    const dropdown = menu.querySelector('[data-account-menu-dropdown]');

    if (!(trigger instanceof HTMLButtonElement) || !(dropdown instanceof HTMLElement)) {
        return;
    }

    const setOpen = (isOpen) => {
        dropdown.classList.toggle('hidden', !isOpen);
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    };

    trigger.addEventListener('click', (event) => {
        event.stopPropagation();
        setOpen(dropdown.classList.contains('hidden'));
    });

    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
});

document.querySelectorAll('[data-mobile-menu-trigger]').forEach((trigger) => {
    if (!(trigger instanceof HTMLButtonElement)) {
        return;
    }

    const menuId = trigger.getAttribute('aria-controls');
    const menu = menuId
        ? trigger.closest('aside, header')?.querySelector(`[id="${menuId}"]`)
        : null;

    if (!(menu instanceof HTMLElement)) {
        return;
    }

    const setOpen = (isOpen) => {
        menu.classList.toggle('hidden', !isOpen);
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        trigger.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    };

    trigger.addEventListener('click', (event) => {
        event.stopPropagation();
        setOpen(menu.classList.contains('hidden'));
    });

    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target) && event.target !== trigger) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
});

const consultationForm = document.querySelector('[data-ai-stream-form]');

if (consultationForm instanceof HTMLFormElement) {
    const submitButton = consultationForm.querySelector('button[type="submit"]');
    const streamPanel = document.querySelector('[data-ai-stream-panel]');
    const streamStatus = document.querySelector('[data-ai-stream-status]');
    const streamOutput = document.querySelector('[data-ai-stream-output]');
    const streamLink = document.querySelector('[data-ai-stream-link]');
    const streamSkeleton = document.querySelector('[data-ai-stream-skeleton]');
    const streamReset = document.querySelector('[data-ai-stream-reset]');
    const streamEmpty = document.querySelector('[data-ai-stream-empty]');
    const questionField = consultationForm.querySelector('[name="question"]');

    document.querySelectorAll('[data-question-suggestion]').forEach((suggestion) => {
        suggestion.addEventListener('click', () => {
            if (suggestion instanceof HTMLButtonElement && questionField instanceof HTMLTextAreaElement) {
                questionField.value = suggestion.dataset.questionSuggestion ?? '';
                questionField.focus();
            }
        });
    });

    if (streamReset instanceof HTMLButtonElement) {
        streamReset.addEventListener('click', () => {
            if (!(questionField instanceof HTMLTextAreaElement)
                || !(streamStatus instanceof HTMLElement)
                || !(streamOutput instanceof HTMLElement)
                || !(streamLink instanceof HTMLAnchorElement)
                || !(streamSkeleton instanceof HTMLElement)
                || !(streamEmpty instanceof HTMLElement)) {
                return;
            }

            questionField.value = '';
            streamStatus.classList.add('hidden');
            streamOutput.classList.add('hidden');
            streamOutput.textContent = '';
            streamSkeleton.classList.add('hidden');
            streamEmpty.classList.remove('hidden');
            streamLink.classList.add('hidden');
            streamReset.classList.add('hidden');
            questionField.focus();
        });
    }

    consultationForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!(submitButton instanceof HTMLButtonElement)
            || !(streamPanel instanceof HTMLElement)
            || !(streamStatus instanceof HTMLElement)
            || !(streamOutput instanceof HTMLElement)
            || !(streamLink instanceof HTMLAnchorElement)
            || !(streamSkeleton instanceof HTMLElement)
            || !(streamReset instanceof HTMLButtonElement)
            || !(streamEmpty instanceof HTMLElement)) {
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Memproses...';
        streamStatus.classList.add('hidden');
        streamStatus.classList.remove('text-clay');
        streamEmpty.classList.add('hidden');
        streamSkeleton.classList.remove('hidden');
        streamOutput.classList.add('hidden');
        streamOutput.textContent = '';
        streamLink.classList.add('hidden');
        streamReset.classList.add('hidden');

        try {
            const response = await fetch(consultationForm.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: new FormData(consultationForm),
            });

            if (!response.ok) {
                const errorResponse = await response.json();
                const validationMessage = Object.values(errorResponse.errors ?? {}).flat()[0];
                throw new Error(validationMessage ?? errorResponse.message ?? 'Permintaan konsultasi gagal.');
            }

            if (!response.body) {
                throw new Error('Browser tidak dapat membaca respons streaming.');
            }

            streamStatus.textContent = 'AI sedang menyusun jawaban...';
            const reader = response.body.getReader();
            const decoder = new TextDecoder();
            let buffer = '';
            let completed = false;

            const processEvent = (rawEvent) => {
                let eventName = 'message';
                const dataLines = [];

                for (const line of rawEvent.split('\n')) {
                    if (line.startsWith('event:')) {
                        eventName = line.slice(6).trim();
                    } else if (line.startsWith('data:')) {
                        dataLines.push(line.slice(5).trimStart());
                    }
                }

                if (dataLines.length === 0) {
                    return;
                }

                const payload = JSON.parse(dataLines.join('\n'));

                if (eventName === 'token') {
                    return;
                } else if (eventName === 'complete') {
                    if (typeof payload.answerHtml !== 'string') {
                        throw new Error('Jawaban selesai, tetapi format hasil tidak dapat ditampilkan.');
                    }

                    streamOutput.innerHTML = payload.answerHtml;
                    streamSkeleton.classList.add('hidden');
                    streamEmpty.classList.add('hidden');
                    streamOutput.classList.remove('hidden');
                    streamOutput.scrollTop = 0;
                    completed = true;
                    streamStatus.classList.add('hidden');
                    streamLink.href = payload.url;
                    streamLink.classList.remove('hidden');
                    streamReset.classList.remove('hidden');
                } else if (eventName === 'error') {
                    throw new Error(payload.message);
                }
            };

            while (true) {
                const { value, done } = await reader.read();
                buffer += decoder.decode(value ?? new Uint8Array(), { stream: !done });
                buffer = buffer.replaceAll('\r\n', '\n');

                const events = buffer.split('\n\n');
                buffer = events.pop() ?? '';
                for (const rawEvent of events) {
                    processEvent(rawEvent);
                }

                if (done) {
                    if (buffer.trim()) {
                        processEvent(buffer);
                    }
                    break;
                }
            }

            if (!completed) {
                throw new Error('Streaming terputus sebelum jawaban tersimpan.');
            }
        } catch (error) {
            streamOutput.textContent = '';
            streamOutput.classList.add('hidden');
            streamSkeleton.classList.add('hidden');
            streamEmpty.classList.remove('hidden');
            streamStatus.classList.remove('hidden');
            streamStatus.textContent = error instanceof Error ? error.message : 'Terjadi kesalahan saat meminta jawaban AI.';
            streamStatus.classList.add('text-clay');
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Tanya AI ↗';
        }
    });
}
