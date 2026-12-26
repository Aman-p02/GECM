/**
 * GEC Modasa Admin - Cumulative Multi-Photo Picker Queue
 * Enhances file inputs named `gallery_files[]` (or `[data-multi-picker]`)
 * so admins can select multiple images at once, append more from any folder,
 * preview thumbnails, and remove individual queued files before submitting.
 */
(function () {
    'use strict';

    var MAX_BYTES = 100 * 1024 * 1024;
    var ALLOWED_EXTS = { jpg: true, jpeg: true, png: true, webp: true, gif: true };

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    }

    function isValidImageFile(file) {
        var name = (file && file.name) ? file.name : '';
        var ext = name.indexOf('.') !== -1 ? name.split('.').pop().toLowerCase() : '';
        if (!ALLOWED_EXTS[ext] && !(file.type && file.type.indexOf('image/') === 0)) {
            return 'Skipped "' + name + '" (only JPG, PNG, WEBP, GIF images allowed).';
        }
        if (file.size > MAX_BYTES) {
            return 'Skipped "' + name + '" (exceeds 100 MB limit).';
        }
        return '';
    }

    function enhanceInput(input) {
        if (!input || input.dataset.multiPickerInit === '1') return;
        input.dataset.multiPickerInit = '1';
        input.multiple = true;

        if (typeof DataTransfer === 'undefined') {
            return;
        }

        var queued = [];
        var objectUrls = [];

        var wrap = document.createElement('div');
        wrap.className = 'gecm-multi-picker';
        wrap.style.cssText = 'margin-top:6px;';

        var dropzone = document.createElement('div');
        dropzone.style.cssText = 'display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; padding:10px 12px; background:#ffffff; border:1.5px dashed #cbd5e1; border-radius:8px; cursor:pointer; transition:border-color 0.2s, background-color 0.2s;';

        var leftInfo = document.createElement('div');
        leftInfo.style.cssText = 'display:flex; align-items:center; gap:8px; color:#475569; font-size:12.5px;';
        leftInfo.innerHTML = '<i class="fas fa-images" style="color:#C2410C; font-size:15px;"></i><span>Drag &amp; drop photos here, or click to select multiple photos</span>';

        var btnRow = document.createElement('div');
        btnRow.style.cssText = 'display:flex; align-items:center; gap:8px; flex-shrink:0;';

        var addBtn = document.createElement('button');
        addBtn.type = 'button';
        addBtn.style.cssText = 'background:#C2410C; color:#ffffff; border:none; border-radius:6px; padding:6px 12px; font-size:12px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:5px;';
        addBtn.innerHTML = '<i class="fas fa-plus"></i> Add Photos';

        var clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.style.cssText = 'display:none; background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; border-radius:6px; padding:5px 10px; font-size:12px; font-weight:600; cursor:pointer;';
        clearBtn.textContent = 'Clear Queue';

        btnRow.appendChild(addBtn);
        btnRow.appendChild(clearBtn);
        dropzone.appendChild(leftInfo);
        dropzone.appendChild(btnRow);

        var statusLine = document.createElement('div');
        statusLine.style.cssText = 'display:none; font-size:12px; font-weight:600; color:#0f172a; margin-top:8px;';

        var errorLine = document.createElement('div');
        errorLine.style.cssText = 'display:none; font-size:12px; color:#b91c1c; margin-top:6px;';

        var previewGrid = document.createElement('div');
        previewGrid.style.cssText = 'display:none; flex-wrap:wrap; gap:10px; margin-top:8px;';

        input.style.display = 'none';
        input.parentNode.insertBefore(wrap, input.nextSibling);
        wrap.appendChild(dropzone);
        wrap.appendChild(errorLine);
        wrap.appendChild(statusLine);
        wrap.appendChild(previewGrid);

        function syncInputFiles() {
            var dt = new DataTransfer();
            queued.forEach(function (file) {
                dt.items.add(file);
            });
            input.files = dt.files;
        }

        function renderQueue() {
            while (objectUrls.length) {
                URL.revokeObjectURL(objectUrls.pop());
            }
            previewGrid.innerHTML = '';

            if (!queued.length) {
                previewGrid.style.display = 'none';
                statusLine.style.display = 'none';
                clearBtn.style.display = 'none';
                addBtn.innerHTML = '<i class="fas fa-plus"></i> Add Photos';
                return;
            }

            previewGrid.style.display = 'flex';
            statusLine.style.display = 'block';
            statusLine.textContent = queued.length + (queued.length === 1 ? ' new photo ready to upload:' : ' new photos ready to upload:');
            clearBtn.style.display = 'inline-block';
            addBtn.innerHTML = '<i class="fas fa-plus"></i> Add More (' + queued.length + ')';

            queued.forEach(function (file, idx) {
                var card = document.createElement('div');
                card.style.cssText = 'position:relative; width:82px; background:#fff; border:1px solid #cbd5e1; border-radius:6px; padding:4px; display:flex; flex-direction:column; gap:3px;';

                var thumb = document.createElement('img');
                var url = URL.createObjectURL(file);
                objectUrls.push(url);
                thumb.src = url;
                thumb.alt = file.name;
                thumb.style.cssText = 'width:100%; height:52px; object-fit:cover; border-radius:4px; display:block;';

                var meta = document.createElement('span');
                meta.style.cssText = 'font-size:10px; color:#475569; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;';
                meta.title = file.name + ' (' + formatBytes(file.size) + ')';
                meta.textContent = file.name;

                var rmBtn = document.createElement('button');
                rmBtn.type = 'button';
                rmBtn.title = 'Remove photo';
                rmBtn.setAttribute('aria-label', 'Remove ' + file.name);
                rmBtn.style.cssText = 'position:absolute; top:-6px; right:-6px; width:20px; height:20px; border-radius:50%; background:#dc2626; color:#fff; border:1.5px solid #fff; font-size:12px; line-height:1; cursor:pointer; display:flex; align-items:center; justify-content:center; padding:0;';
                rmBtn.innerHTML = '&times;';
                rmBtn.addEventListener('click', function (ev) {
                    ev.stopPropagation();
                    queued.splice(idx, 1);
                    syncInputFiles();
                    renderQueue();
                });

                card.appendChild(rmBtn);
                card.appendChild(thumb);
                card.appendChild(meta);
                previewGrid.appendChild(card);
            });
        }

        function appendFiles(fileList) {
            errorLine.style.display = 'none';
            errorLine.textContent = '';
            var msgs = [];
            Array.prototype.forEach.call(fileList || [], function (file) {
                var err = isValidImageFile(file);
                if (err) {
                    msgs.push(err);
                    return;
                }
                var dup = queued.some(function (q) {
                    return q.name === file.name && q.size === file.size && q.lastModified === file.lastModified;
                });
                if (!dup) {
                    queued.push(file);
                }
            });
            if (msgs.length) {
                errorLine.textContent = msgs.join(' ');
                errorLine.style.display = 'block';
            }
            syncInputFiles();
            renderQueue();
        }

        input._resetMultiPicker = function () {
            queued = [];
            errorLine.style.display = 'none';
            syncInputFiles();
            renderQueue();
        };

        input.addEventListener('change', function () {
            if (input.dataset.internalSync === '1') return;
            var picked = Array.prototype.slice.call(input.files || []);
            if (picked.length) {
                appendFiles(picked);
            }
        });

        addBtn.addEventListener('click', function (ev) {
            ev.stopPropagation();
            input.dataset.internalSync = '1';
            input.value = '';
            delete input.dataset.internalSync;
            input.click();
        });

        dropzone.addEventListener('click', function (ev) {
            if (ev.target === clearBtn) return;
            input.dataset.internalSync = '1';
            input.value = '';
            delete input.dataset.internalSync;
            input.click();
        });

        clearBtn.addEventListener('click', function (ev) {
            ev.stopPropagation();
            input._resetMultiPicker();
        });

        dropzone.addEventListener('dragover', function (ev) {
            ev.preventDefault();
            dropzone.style.borderColor = '#C2410C';
            dropzone.style.backgroundColor = '#fff7ed';
        });
        dropzone.addEventListener('dragleave', function () {
            dropzone.style.borderColor = '#cbd5e1';
            dropzone.style.backgroundColor = '#ffffff';
        });
        dropzone.addEventListener('drop', function (ev) {
            ev.preventDefault();
            dropzone.style.borderColor = '#cbd5e1';
            dropzone.style.backgroundColor = '#ffffff';
            if (ev.dataTransfer && ev.dataTransfer.files) {
                appendFiles(ev.dataTransfer.files);
            }
        });
    }

    function initAll() {
        var inputs = document.querySelectorAll('input[type="file"][name="gallery_files[]"], input[type="file"][data-multi-picker="1"]');
        Array.prototype.forEach.call(inputs, enhanceInput);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
    window.gecmInitMultiPhotoPickers = initAll;
})();
