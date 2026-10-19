{{-- عارض الصور: بيتفتح بالحدث pf-view. الصورة بتتحمّل من route محمي وقت الفتح بس. --}}
<div x-data="pfViewer" @pf-view.window="onView" @keydown.escape.window="onEsc">

    <div x-cloak x-show="open" x-transition.opacity class="pf-viewer" @click.self="close" role="dialog"
        aria-modal="true">

        <div class="clinic-surface-card pf-viewer__panel" @click.stop>

            <div class="pf-viewer__head">
                <p class="pf-viewer__name" x-text="fileName"></p>

                <div class="pf-viewer__tools">
                    <a class="btn btn-outline btn-sm" :href="fileDownload">
                        <i data-lucide="download" class="size-4"></i>
                        تحميل
                    </a>
                    <button type="button" class="btn btn-icon" @click="close" aria-label="إغلاق" title="إغلاق">
                        <i data-lucide="x" class="size-5"></i>
                    </button>
                </div>
            </div>

            <div class="pf-viewer__body">
                <img :src="fileUrl" :alt="fileName">
            </div>

        </div>
    </div>
</div>
