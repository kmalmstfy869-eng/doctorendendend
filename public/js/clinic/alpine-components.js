(function () {
    'use strict';
    var parse = function (v) { try { return JSON.parse(v); } catch (e) { return null; } };
    document.addEventListener('alpine:init', function () { window.Alpine.data('pfViewer', function () { return {
        open: false, file: null,
        get fileName() { return this.file ? this.file.name : ''; }, get fileUrl() { return this.file ? this.file.url : null; }, get fileDownload() { return this.file ? this.file.download : '#'; },
        show(f) { this.file = f; this.open = true; document.body.classList.add('overflow-hidden'); },
        close() { this.open = false; this.file = null; document.body.classList.remove('overflow-hidden'); },
        onView(e) { var f = e.detail; if (typeof f === 'string') { f = parse(f); } if (f) { this.show(f); } }, onEsc() { if (this.open) { this.close(); } }
    }; }); });

    document.addEventListener('alpine:init', function () { window.Alpine.data('pfUpload', function () { return {
        open: false,
        busy: false,
        locked: false,
        fileName: '',
        clientError: '',
        fileErr: '',
        patientErr: '',
        maxMb: 25,
        maxBytes: 0,
        allowed: ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'],
        initialPatient: null,

        get dropText() { return this.fileName || 'اضغط لاختيار ملف'; },
        get errText() { return this.clientError || this.fileErr; },
        get hasErr() { return !!(this.clientError || this.fileErr); },

        init() {
            const d = this.$el.dataset;
            this.open = d.open === '1'; this.locked = d.locked === '1'; this.fileErr = d.fileErr || ''; this.patientErr = d.patientErr || '';
            this.maxMb = Number(d.maxMb) || 25; this.maxBytes = this.maxMb * 1024 * 1024;
            try { this.initialPatient = JSON.parse(d.initialPatient || 'null'); } catch (e) { this.initialPatient = null; }
            if (this.initialPatient) {
                this.$nextTick(() => this.setPatient(this.initialPatient));
            }
        },

        // فحص سريع في المتصفح للتسهيل بس. الفحص الحقيقي بيتم في السيرفر.
        pick(e) {
            const f = e.target.files[0];
            this.clientError = '';
            this.fileErr = '';
            this.fileName = '';
            if (!f) return;
            if (f.size > this.maxBytes) {
                this.clientError = 'حجم الملف أكبر من ' + this.maxMb + ' ميجا.';
                e.target.value = '';
                return;
            }
            if (!this.allowed.includes(f.type)) {
                this.clientError = 'نوع الملف غير مسموح. المسموح: PDF, JPG, PNG, WEBP.';
                e.target.value = '';
                return;
            }
            this.fileName = f.name;
        },

        openModal() {
            this.busy = false;
            this.fileName = '';
            this.clientError = '';
            this.fileErr = '';
            this.patientErr = '';
            this.$refs.form.reset();
            this.setPatient(null);
            this.open = true;
        },

        submit(e) {
            this.patientErr = '';
            if (!this.locked) {
                const id = this.$refs.form.querySelector('[data-patient-search-id]');
                if (!id || !id.value) {
                    e.preventDefault();
                    this.patientErr = 'اختر المريض أولًا.';
                    return;
                }
            }
            if (!this.fileName) {
                e.preventDefault();
                this.clientError = 'اختر ملفًا أولًا.';
                return;
            }
            this.busy = true;
        },

        // نفس فكرة rxSetPatient في فورم الروشتة: بنظبط عناصر البحث الجاهزة (patient_search.js).
        setPatient(p) {
            const box = this.$refs.form.querySelector('[data-patient-search]');
            if (!box) return;
            const q = (s) => box.querySelector(s);
            if (q('[data-patient-search-id]')) q('[data-patient-search-id]').value = p ? p.id : '';
            if (q('[data-patient-search-input]')) q('[data-patient-search-input]').value = '';
            const results = q('[data-patient-search-results]');
            if (results) { results.innerHTML = ''; results.classList.add('hidden'); }
            if (q('[data-patient-search-selected-name]')) q('[data-patient-search-selected-name]').textContent = p ? (p.name || '') : '';
            if (q('[data-patient-search-selected-phone]')) q('[data-patient-search-selected-phone]').textContent = p ? (p.phone || 'لا يوجد رقم هاتف') : '';
            if (q('[data-patient-search-selected]')) q('[data-patient-search-selected]').classList.toggle('hidden', !p);
            if (q('[data-patient-search-picker]')) q('[data-patient-search-picker]').classList.toggle('hidden', !!p);
        },}; }); });

    document.addEventListener('alpine:init', function () { window.Alpine.data('invoiceForm', function () { return {
        open: false,
        showErrors: false,
        errors: {},

        locked: false,
        party: 'patient',
        type: 'income',
        f: { title: '', amount: '', notes: '' },

        init() {
            const d = this.$el.dataset;
            this.open = d.open === '1'; this.showErrors = d.showErrors === '1'; this.locked = d.locked === '1';
            this.party = d.party || 'patient'; this.type = d.type || 'income';
            try { this.errors = JSON.parse(d.errors || '{}'); } catch (e) { this.errors = {}; }
            try { this.f = JSON.parse(d.fields || 'null') || this.blank(); } catch (e) { this.f = this.blank(); }
        },

        err(key) {
            return this.showErrors ? (this.errors[key] || '') : '';
        },

        blank() {
            return {
                title: '',
                amount: '',
                notes: '',
            };
        },

        resetPatient() {
            const box = this.$refs.form.querySelector('[data-patient-search]');
            if (!box) return;

            const id = box.querySelector('[data-patient-search-id]');
            const selected = box.querySelector('[data-patient-search-selected]');
            const picker = box.querySelector('[data-patient-search-picker]');
            const input = box.querySelector('[data-patient-search-input]');
            const results = box.querySelector('[data-patient-search-results]');

            if (id) id.value = '';
            if (input) input.value = '';

            if (results) {
                results.innerHTML = '';
                results.classList.add('hidden');
            }

            if (selected) selected.classList.add('hidden');
            if (picker) picker.classList.remove('hidden');
        },

        openCreate() {
            this.party = 'patient';
            this.type = 'income';
            this.f = this.blank();
            this.showErrors = false;

            if (!this.locked) {
                this.resetPatient();
            }

            this.open = true;
        },}; }); });

    document.addEventListener('alpine:init', function () { window.Alpine.data('prescriptionForm', function () { return {
        rxOpen: false,
        rxShowErrors: false,
        rxErrors: {},

        rxBusy: false,

        rxLocked: false,

        rxEdit: false,
        rxId: '',

        rxAction: '',
        rxCreateAction: '',
        rxUpdateTemplate: '',

        rxMode: 'registered',

        rxInitialPatient: null,

        rxSeq: 0,

        rxF: { next_visit_date: '', notes: '', patient_name: '', patient_phone: '' },

        rxMeds: [],

        rxInitMeds: [],

        init() {
            const d = this.$el.dataset;
            const j = (v, fb) => { try { return v ? JSON.parse(v) : fb; } catch (e) { return fb; } };
            this.rxOpen = d.open === '1'; this.rxShowErrors = d.showErrors === '1'; this.rxLocked = d.locked === '1'; this.rxEdit = d.edit === '1';
            this.rxId = d.id || ''; this.rxAction = d.action || ''; this.rxCreateAction = d.createAction || ''; this.rxUpdateTemplate = d.updateTemplate || ''; this.rxMode = d.mode || 'registered';
            this.rxErrors = j(d.errors, {}); this.rxInitialPatient = j(d.initialPatient, null); this.rxF = j(d.fields, this.rxBlankFields()); this.rxInitMeds = j(d.meds, []);
            this.rxMeds =
                this.rxInitMeds.map(
                    (m) => this.rxMakeMed(m)
                );

            if (this.rxOpen) {
                this.$nextTick(() => {
                    this.rxGrowAll();

                    if (this.rxInitialPatient) {
                        this.rxSetPatient(this.rxInitialPatient);
                    }
                });
            }
        },

        rxMakeMed(m) {
            this.rxSeq++;

            return {
                _k: this.rxSeq,

                name: m.name || '',
                dose: m.dose || '',
                frequency: m.frequency || '',
                duration: m.duration || '',
                timing: m.timing || '',
                notes: m.notes || '',
            };
        },

        get medRows() { return this.rxMeds.map(function (med, i) { return { med: med, idx: i, num: i + 1 }; }); },
        setMed(e) { var t = e.currentTarget; var m = this.rxMeds[Number(t.dataset.i)]; if (m) { m[t.dataset.f] = t.value; } },
        removeMed(e) { this.removeMedication(Number(e.currentTarget.dataset.i)); },
        growEvent(e) { this.rxGrow(e.currentTarget); },
        onEdit(e) { this.openEditPrescription(e.detail); },

        rxBlankFields() {
            return {
                next_visit_date: '',
                notes: '',
                patient_name: '',
                patient_phone: '',
            };
        },

        rxErr(key) {
            return this.rxShowErrors
                ? (this.rxErrors[key] || '')
                : '';
        },

        rxGrow(el) {
            el.style.height = 'auto';
            el.style.height =
                el.scrollHeight + 2 + 'px';
        },

        rxGrowAll() {
            if (!this.$refs.rxForm) {
                return;
            }

            this.$refs.rxForm
                .querySelectorAll(
                    'textarea.bq-rx-textarea'
                )
                .forEach((el) => this.rxGrow(el));
        },

        rxSetPatient(p) {
            const box =
                this.$refs.rxForm
                    ? this.$refs.rxForm.querySelector(
                        '[data-patient-search]'
                    )
                    : null;

            if (!box) {
                return;
            }

            const idInput =
                box.querySelector(
                    '[data-patient-search-id]'
                );

            const selected =
                box.querySelector(
                    '[data-patient-search-selected]'
                );

            const picker =
                box.querySelector(
                    '[data-patient-search-picker]'
                );

            const searchInput =
                box.querySelector(
                    '[data-patient-search-input]'
                );

            const results =
                box.querySelector(
                    '[data-patient-search-results]'
                );

            const nameEl =
                box.querySelector(
                    '[data-patient-search-selected-name]'
                );

            const phoneEl =
                box.querySelector(
                    '[data-patient-search-selected-phone]'
                );

            if (idInput) {
                idInput.value = p ? p.id : '';
            }

            if (searchInput) {
                searchInput.value = '';
            }

            if (results) {
                results.innerHTML = '';
                results.classList.add('hidden');
            }

            if (nameEl) {
                nameEl.textContent =
                    p ? (p.name || '') : '';
            }

            if (phoneEl) {
                phoneEl.textContent =
                    p
                        ? (p.phone || 'لا يوجد رقم هاتف')
                        : '';
            }

            if (selected) {
                selected.classList.toggle(
                    'hidden',
                    !p
                );
            }

            if (picker) {
                picker.classList.toggle(
                    'hidden',
                    !!p
                );
            }
        },

        rxSwitchMode(mode) {
            if (
                this.rxLocked ||
                this.rxEdit ||
                mode === this.rxMode
            ) {
                return;
            }

            if (mode === 'external') {
                this.rxSetPatient(null);
            }

            this.rxMode = mode;
        },

        addMedication() {
            if (this.rxMeds.length >= 30) {
                return;
            }

            this.rxMeds.push(
                this.rxMakeMed({})
            );

            this.$nextTick(() => {
                const inputs =
                    this.$refs.rxForm.querySelectorAll(
                        '[data-rx-med-name]'
                    );

                if (inputs.length) {
                    inputs[
                        inputs.length - 1
                    ].focus();
                }
            });
        },

        removeMedication(i) {
            if (this.rxMeds.length > 1) {
                this.rxMeds.splice(i, 1);
            }
        },

        openCreatePrescription() {
            this.rxEdit = false;
            this.rxId = '';

            this.rxAction =
                this.rxCreateAction;

            this.rxF =
                this.rxBlankFields();

            this.rxMeds = [
                this.rxMakeMed({})
            ];

            this.rxShowErrors = false;
            this.rxBusy = false;

            this.rxMode = 'registered';

            this.rxSetPatient(null);

            this.rxOpen = true;

            this.$nextTick(() => {
                this.rxGrowAll();
            });
        },

        openEditPrescription(p) {
            if (typeof p === 'string') { try { p = JSON.parse(p); } catch (e) { return; } }
            const f =
                this.rxBlankFields();

            [
                'next_visit_date',
                'notes',
                'patient_name',
                'patient_phone'
            ].forEach((k) => {
                if (
                    p[k] !== null &&
                    p[k] !== undefined &&
                    p[k] !== ''
                ) {
                    f[k] = p[k];
                }
            });

            this.rxEdit = true;

            this.rxId = p.id;

            this.rxAction =
                this.rxUpdateTemplate.replace(
                    '__ID__',
                    p.id
                );

            this.rxF = f;

            this.rxMeds =
                (
                    Array.isArray(p.medications) &&
                    p.medications.length
                )
                    ? p.medications
                    : [{}];

            this.rxMeds =
                this.rxMeds.map(
                    (m) => this.rxMakeMed(m)
                );

            this.rxShowErrors = false;
            this.rxBusy = false;

            if (p.patient_id) {
                this.rxMode = 'registered';

                this.rxSetPatient({
                    id: p.patient_id,
                    name: p.patient_name,
                    phone: p.patient_phone
                });
            } else {
                this.rxMode = 'external';

                this.rxSetPatient(null);
            }

            this.rxOpen = true;

            this.$nextTick(() => {
                this.rxGrowAll();
            });
        },}; }); });

    document.addEventListener('alpine:init', function () { window.Alpine.data('visitForm', function () { return {
    open: false,
    isEdit: false,
    visitId: '',

    action: '',
    createAction: '',
    updateTemplate: '',

    createTitle: '',
    editTitle: '',

    patientLocked: false,

    pMode: 'registered',

    showErrors: false,
    errors: {},

    initialPatient: null,

    f: {},

    init() {
            const d = this.$el.dataset;
            const j = (v, fb) => { try { return v ? JSON.parse(v) : fb; } catch (e) { return fb; } };
            this.open = d.open === '1'; this.isEdit = d.edit === '1'; this.visitId = d.visitId || ''; this.action = d.action || '';
            this.createAction = d.createAction || ''; this.updateTemplate = d.updateTemplate || ''; this.createTitle = d.createTitle || ''; this.editTitle = d.editTitle || '';
            this.patientLocked = d.locked === '1'; this.pMode = d.mode || 'registered'; this.showErrors = d.open === '1';
            this.errors = j(d.errors, {}); this.initialPatient = j(d.initialPatient, null); this.f = j(d.fields, this.blankFields());
            if (d.open === '1') { this.$nextTick(() => { this.growAll(); if (this.initialPatient) { this.setPatient(this.initialPatient); } }); }
        },

        growEvent(e) { this.grow(e.currentTarget); },

        err(key) {
        return this.showErrors ?
            (this.errors[key] || '') :
            '';
    },

    blankFields() {
        return {
            complaint: '',
            symptoms: '',
            diagnosis: '',
            required_tests: '',
            required_radiology: '',
            notes: '',
            next_visit_date: '',
            patient_name: '',
            patient_phone: '',
        };
    },

    grow(el) {
        el.style.height = 'auto';
        el.style.height = el.scrollHeight + 2 + 'px';
    },

    growAll() {
        if (!this.$refs.form) return;

        this.$refs.form
            .querySelectorAll('textarea.bq-visit-textarea')
            .forEach((el) => this.grow(el));
    },

    setPatient(p) {
        const box = this.$refs.form ?
            this.$refs.form.querySelector('[data-patient-search]') :
            null;

        if (!box) return;

        const idInput =
            box.querySelector('[data-patient-search-id]');

        const selected =
            box.querySelector('[data-patient-search-selected]');

        const picker =
            box.querySelector('[data-patient-search-picker]');

        const searchInput =
            box.querySelector('[data-patient-search-input]');

        const results =
            box.querySelector('[data-patient-search-results]');

        const nameEl =
            box.querySelector('[data-patient-search-selected-name]');

        const phoneEl =
            box.querySelector('[data-patient-search-selected-phone]');

        if (idInput) {
            idInput.value = p ? p.id : '';
        }

        if (searchInput) {
            searchInput.value = '';
        }

        if (results) {
            results.innerHTML = '';
            results.classList.add('hidden');
        }

        if (nameEl) {
            nameEl.textContent = p ? (p.name || '') : '';
        }

        if (phoneEl) {
            phoneEl.textContent =
                p ?
                (p.phone || 'لا يوجد رقم هاتف') :
                '';
        }

        if (selected) {
            selected.classList.toggle('hidden', !p);
        }

        if (picker) {
            picker.classList.toggle('hidden', !!p);
        }
    },

    switchPatientMode(mode) {
        if (
            this.patientLocked ||
            this.isEdit ||
            mode === this.pMode
        ) {
            return;
        }

        if (mode === 'external') {
            this.setPatient(null);
        }

        this.pMode = mode;
    },

    openCreate() {
        this.isEdit = false;
        this.visitId = '';

        this.action = this.createAction;

        this.f = this.blankFields();

        this.pMode = 'registered';

        this.setPatient(null);

        this.showErrors = false;

        this.open = true;

        this.$nextTick(() => {
            this.growAll();
        });
    },

    openEdit(v) {
        if (typeof v === 'string') { try { v = JSON.parse(v); } catch (e) { return; } }
        const next = this.blankFields();

        Object.keys(next).forEach((k) => {
            if (
                v[k] !== null &&
                v[k] !== undefined &&
                v[k] !== ''
            ) {
                next[k] = v[k];
            }
        });

        this.isEdit = true;

        this.visitId = v.id;

        this.action =
            this.updateTemplate.replace(
                '__VISIT__',
                v.id
            );

        this.f = next;

        if (v.patient_id) {
            this.pMode = 'registered';

            this.setPatient({
                id: v.patient_id,
                name: v.patient_name,
                phone: v.patient_phone
            });
        } else {
            this.pMode = 'external';

            this.setPatient(null);
        }

        this.showErrors = false;

        this.open = true;

        this.$nextTick(() => {
            this.growAll();
        });
    },}; }); });

    document.addEventListener('alpine:init', function () {
        window.Alpine.data('modalDialog', function () {
            return {
                show: false, name: '', focusable: false,
                init() {
                    const d = this.$el.dataset;
                    this.name = d.name || ''; this.show = d.show === '1'; this.focusable = d.focusable === '1';
                    this.$watch('show', (value) => {
                        if (value) {
                            document.body.classList.add('overflow-y-hidden');
                            if (this.focusable) { setTimeout(() => { const f = this.firstFocusable(); if (f) { f.focus(); } }, 100); }
                        } else {
                            document.body.classList.remove('overflow-y-hidden');
                        }
                    });
                },
                hide() { this.show = false; },
                onOpen(e) { if (e.detail == this.name) { this.show = true; } },
                onClose(e) { if (e.detail == this.name) { this.show = false; } },
                focusables() {
                    const selector = "a, button, input:not([type='hidden']), textarea, select, details, [tabindex]:not([tabindex='-1'])";
                    return [...this.$el.querySelectorAll(selector)].filter((el) => !el.hasAttribute('disabled'));
                },
                firstFocusable() { return this.focusables()[0]; },
                lastFocusable() { return this.focusables().slice(-1)[0]; },
                nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable(); },
                prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable(); },
                nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1); },
                prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) - 1; },
                onTab(e) { if (!e.shiftKey) { const n = this.nextFocusable(); if (n) { n.focus(); } } },
                onPrev() { const p = this.prevFocusable(); if (p) { p.focus(); } }
            };
        });
    });})();