{{-- Modal Konfirmasi Kustom untuk Portal Member (mendukung mode terang & gelap) --}}
<div id="memberConfirmModal"
     class="member-modal-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="memberConfirmTitle"
     aria-describedby="memberConfirmMessage"
     style="display: none;"
     onclick="handleMemberModalBackdrop(event)">
    <div class="member-modal-box">
        <div class="member-modal-icon variant-primary" id="memberConfirmIconWrapper" aria-hidden="true"></div>
        <h3 class="member-modal-title" id="memberConfirmTitle">Konfirmasi</h3>
        <p class="member-modal-message" id="memberConfirmMessage"></p>
        <div class="member-modal-actions">
            <button type="button" class="btn-member-modal-cancel" id="memberConfirmCancelBtn" onclick="closeMemberConfirmModal()">Batal</button>
            <button type="button" class="btn-member-modal-confirm variant-primary" id="memberConfirmSubmitBtn" onclick="submitMemberConfirmForm()">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<script>
    (function () {
        let activeMemberForm = null;
        let activeMemberConfirmText = 'Ya, Lanjutkan';
        let activeMemberLoadingText = 'Memproses...';

        const MEMBER_MODAL_ICONS = {
            extend: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
            book: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
            cancel: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
            danger: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
            warning: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
            success: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
        };

        function escapeMemberHtml(text) {
            const div = document.createElement('div');
            div.textContent = text == null ? '' : String(text);
            return div.innerHTML;
        }

        window.openMemberConfirmModal = function (event, options) {
            if (event) {
                event.preventDefault();
                activeMemberForm = event.target.tagName === 'FORM' ? event.target : event.target.closest('form');
            }

            const opts = options || {};
            const variant = opts.variant || 'primary';
            const iconType = opts.icon || variant;
            const title = opts.title || 'Konfirmasi Tindakan';
            const messageHtml = opts.messageHtml || escapeMemberHtml(opts.message || 'Apakah Anda yakin ingin melanjutkan?');
            const note = opts.note || '';

            activeMemberConfirmText = opts.confirmText || 'Ya, Lanjutkan';
            activeMemberLoadingText = opts.loadingText || 'Memproses...';

            const iconWrapper = document.getElementById('memberConfirmIconWrapper');
            iconWrapper.className = 'member-modal-icon variant-' + variant;
            iconWrapper.innerHTML = MEMBER_MODAL_ICONS[iconType] || MEMBER_MODAL_ICONS.book;

            document.getElementById('memberConfirmTitle').textContent = title;

            const messageEl = document.getElementById('memberConfirmMessage');
            messageEl.innerHTML = messageHtml + (note
                ? '<span class="member-modal-note">' + escapeMemberHtml(note) + '</span>'
                : '');

            document.getElementById('memberConfirmCancelBtn').textContent = opts.cancelText || 'Batal';

            const submitBtn = document.getElementById('memberConfirmSubmitBtn');
            submitBtn.className = 'btn-member-modal-confirm variant-' + variant;
            submitBtn.disabled = false;
            submitBtn.textContent = activeMemberConfirmText;

            const modal = document.getElementById('memberConfirmModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        };

        window.openMemberBookingModal = function (event, form) {
            const title = (form && form.dataset && form.dataset.bookTitle) ? form.dataset.bookTitle : 'buku ini';
            window.openMemberConfirmModal(event, {
                title: 'Konfirmasi Booking Buku',
                messageHtml: 'Apakah Anda ingin membooking buku <strong>' + escapeMemberHtml(title) + '</strong>?',
                note: 'Batas waktu pengambilan adalah 1 hari (24 jam) di perpustakaan setelah booking.',
                confirmText: 'Ya, Booking Sekarang',
                loadingText: 'Memproses...',
                variant: 'primary',
                icon: 'book'
            });
        };

        window.openMemberExtendModal = function (event, form) {
            const trxCode = (form && form.dataset && form.dataset.trxCode) ? form.dataset.trxCode : '';
            const msg = trxCode
                ? 'Ajukan permohonan perpanjangan masa pinjam selama <strong>3 hari</strong> untuk transaksi <strong>' + escapeMemberHtml(trxCode) + '</strong>?'
                : 'Ajukan permohonan perpanjangan masa pinjam selama <strong>3 hari</strong>?';

            window.openMemberConfirmModal(event, {
                title: 'Ajukan Perpanjangan Pinjaman',
                messageHtml: msg,
                note: 'Permohonan akan dikirim ke petugas perpustakaan untuk dikonfirmasi (ACC).',
                confirmText: 'Ya, Ajukan',
                loadingText: 'Mengajukan...',
                variant: 'primary',
                icon: 'extend'
            });
        };

        window.openMemberCancelBookingModal = function (event, form) {
            const trxCode = (form && form.dataset && form.dataset.trxCode) ? form.dataset.trxCode : '';
            const msg = trxCode
                ? 'Apakah Anda yakin ingin membatalkan booking <strong>' + escapeMemberHtml(trxCode) + '</strong>?'
                : 'Apakah Anda yakin ingin membatalkan booking ini?';

            window.openMemberConfirmModal(event, {
                title: 'Batalkan Booking Buku',
                messageHtml: msg,
                note: 'Stok buku yang dibooking akan langsung dikembalikan ke katalog.',
                confirmText: 'Ya, Batalkan',
                loadingText: 'Membatalkan...',
                variant: 'danger',
                icon: 'cancel'
            });
        };

        window.closeMemberConfirmModal = function () {
            const modal = document.getElementById('memberConfirmModal');
            const submitBtn = document.getElementById('memberConfirmSubmitBtn');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = activeMemberConfirmText;
            }
            if (modal) {
                modal.style.display = 'none';
            }
            document.body.style.overflow = '';
            activeMemberForm = null;
        };

        window.handleMemberModalBackdrop = function (event) {
            if (event.target && event.target.id === 'memberConfirmModal') {
                window.closeMemberConfirmModal();
            }
        };

        window.submitMemberConfirmForm = function () {
            if (activeMemberForm) {
                const submitBtn = document.getElementById('memberConfirmSubmitBtn');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = activeMemberLoadingText;
                }
                activeMemberForm.submit();
            }
        };

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('memberConfirmModal');
                if (modal && modal.style.display === 'flex') {
                    window.closeMemberConfirmModal();
                }
            }
        });
    })();
</script>
