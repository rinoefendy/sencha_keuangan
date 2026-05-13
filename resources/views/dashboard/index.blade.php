@php
    $fmtIdr = fn (float|int $n): string => 'Rp '.number_format((float) $n, 0, ',', '.');
    $__entriReopen = $errors->any() && old('account_id');
    $__entriOldAccountName = $__entriReopen
        ? \App\Models\Account::query()->find(old('account_id'))?->name
        : null;
@endphp
<x-app-layout>
    <x-slot name="header">
        <x-sencha-breadcrumb :items="[['label' => 'Dashboard']]" />
        <div class="sencha-header-row">
            <h2 class="sencha-header-title">Dashboard</h2>
            <span class="text-sm text-muted">Ringkasan &amp; aktivitas</span>
        </div>
    </x-slot>

    <div class="sencha-dash sencha-page--with-mobile-actions"
         x-data="{
            tab: 'semua',
            accounts: @js($accountsForJs),
            allSum: @js($allBalanceSum),
            dummyMetrics: @js($dummyMetrics),
            flowMetrics: @js($flowMetrics),
            categoriesForJs: @js($categoriesForJs),
            todayStr: '{{ now()->toDateString() }}',
            entriOpen: false,
            pickAccountOpen: false,
            pickAccountFlow: null,
            entriFlow: null,
            entriTargetAccountId: null,
            entriTargetAccountName: '',
            entriParentId: '',
            entriChildId: '',
            balance() {
                if (this.tab === 'semua') return Number(this.allSum) || 0;
                const row = this.accounts.find(x => String(x.id) === String(this.tab));
                return row ? (Number(row.opening_balance) || 0) : 0;
            },
            metrics() {
                const k = this.tab === 'semua' ? 'semua' : String(this.tab);
                return this.dummyMetrics[k] || this.dummyMetrics.semua;
            },
            flow() {
                const k = this.tab === 'semua' ? 'semua' : String(this.tab);
                return this.flowMetrics[k] || this.flowMetrics.semua;
            },
            fmt(v) {
                const n = Number(v) || 0;
                return 'Rp ' + n.toLocaleString('id-ID');
            },
            donutStyle() {
                const p = Math.min(100, Math.max(0, Number(this.metrics().budget_used_pct) || 0));
                return { '--dash-pct': String(p) };
            },
            rootsForEntri() {
                const id = this.entriTargetAccountId;
                const flow = this.entriFlow;
                if (!id || !flow || !this.categoriesForJs) return [];
                const bucket = this.categoriesForJs[id];
                if (!bucket) return [];
                return bucket[flow] || [];
            },
            childrenForEntri() {
                if (!this.entriParentId) return [];
                const roots = this.rootsForEntri();
                const p = roots.find(x => String(x.id) === String(this.entriParentId));
                return p && p.children ? p.children : [];
            },
            effectiveCategoryId() {
                if (this.entriChildId) return this.entriChildId;
                if (this.entriParentId) return this.entriParentId;
                return '';
            },
            categorySettingsUrl() {
                const row = this.accounts.find(x => String(x.id) === String(this.entriTargetAccountId));
                return row && row.categories_url ? row.categories_url : '#';
            },
            peersForEntri() {
                const id = this.entriTargetAccountId;
                const flow = this.entriFlow;
                if (!id || !flow || !this.categoriesForJs) return [];
                const bucket = this.categoriesForJs[id];
                if (!bucket) return [];
                return bucket['peer_' + flow] || [];
            },

            /* ── Kelola Kategori Modal ─────────────────────────── */
            kelolaCatOpen: false,
            kelolaCatError: '',
            /* Layar 1: tambah induk baru */
            kelolaCatNewName: '',
            kelolaCatNewLoading: false,
            /* Layar 2: detail per-induk */
            kelolaCatDetailId: null,
            kelolaCatDetailName: '',
            kelolaCatDetailSubs: [],   /* [{id, name, isNew}] */
            kelolaCatDetailOrigIds: [],
            kelolaCatDetailNewSub: '',
            kelolaCatDetailSaving: false,

            openKelolaKat(prefillName) {
                this.kelolaCatOpen = true;
                this.kelolaCatError = '';
                this.kelolaCatDetailId = null;
                this.kelolaCatNewName = prefillName || '';
                this.$nextTick(() => {
                    const inp = this.$refs.kelolaCatNameInput;
                    if (inp) inp.focus();
                });
            },
            closeKelolaKat() {
                this.kelolaCatOpen = false;
                this.kelolaCatDetailId = null;
                this.kelolaCatError = '';
            },
            kelolaRoots() {
                const bucket = this.categoriesForJs[this.entriTargetAccountId];
                if (!bucket) return [];
                return bucket[this.entriFlow] || [];
            },
            openKelolaDetail(root) {
                this.kelolaCatDetailId = root.id;
                this.kelolaCatDetailName = root.name;
                this.kelolaCatDetailSubs = (root.children || []).map(c => ({ id: c.id, name: c.name, isNew: false }));
                this.kelolaCatDetailOrigIds = (root.children || []).map(c => c.id);
                this.kelolaCatDetailNewSub = '';
                this.kelolaCatError = '';
            },
            closeKelolaDetail() {
                this.kelolaCatDetailId = null;
                this.kelolaCatDetailSubs = [];
                this.kelolaCatDetailOrigIds = [];
                this.kelolaCatError = '';
            },
            kelolaCatAddSubLocal() {
                const name = this.kelolaCatDetailNewSub.trim();
                if (!name) return;
                this.kelolaCatDetailSubs.push({ id: null, name, isNew: true });
                this.kelolaCatDetailNewSub = '';
                this.$nextTick(() => { this.$refs.kelolaCatSubInput?.focus(); });
            },
            kelolaCatRemoveSub(idx) {
                this.kelolaCatDetailSubs.splice(idx, 1);
            },
            _csrf() {
                return document.querySelector('meta[name=csrf-token]')?.content || '';
            },
            _catUrl(catId) {
                const base = this.categorySettingsUrl().replace(/\/$/, '');
                return catId ? base + '/' + catId : base;
            },
            _jsonHeaders() {
                return { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this._csrf() };
            },
            peerDisclosureUrl() {
                const u = this.categorySettingsUrl();
                if (!u || u === '#') return '#';
                return u.replace(/\/$/, '') + '/peer-disclosure';
            },
            peerPoolForFlow() {
                const bucket = this.categoriesForJs[this.entriTargetAccountId];
                if (!bucket || !this.entriFlow) return [];
                return bucket['peer_' + this.entriFlow + '_pool'] || [];
            },
            peerCandidatesNotDisclosed() {
                const pool = this.peerPoolForFlow();
                const shown = this.peersForEntri();
                const sk = new Set(shown.map(s => String(s).toLowerCase().trim()));
                return pool.filter(n => !sk.has(String(n).toLowerCase().trim()));
            },
            stripPeerNameFromClientState(name) {
                const k = String(name).toLowerCase().trim();
                const bucket = this.categoriesForJs[this.entriTargetAccountId];
                if (!bucket) return;
                const f = this.entriFlow;
                const pk = 'peer_' + f + '_pool';
                const sk = 'peer_' + f;
                if (bucket[pk]) bucket[pk] = bucket[pk].filter(n => String(n).toLowerCase().trim() !== k);
                if (bucket[sk]) bucket[sk] = bucket[sk].filter(n => String(n).toLowerCase().trim() !== k);
            },
            async kelolaPeerReveal(name) {
                this.kelolaCatError = '';
                try {
                    const res = await fetch(this.peerDisclosureUrl(), {
                        method: 'POST',
                        headers: this._jsonHeaders(),
                        body: JSON.stringify({ type: this.entriFlow, peer_name: name }),
                    });
                    const d = await res.json();
                    if (!d.ok) {
                        this.kelolaCatError = d.message || 'Gagal menampilkan saran.';
                        return;
                    }
                    const canon = d.peer_name || name;
                    const bucket = this.categoriesForJs[this.entriTargetAccountId];
                    const key = 'peer_' + this.entriFlow;
                    if (!bucket[key]) bucket[key] = [];
                    const nk = String(canon).toLowerCase().trim();
                    if (!bucket[key].some(x => String(x).toLowerCase().trim() === nk)) bucket[key].push(canon);
                } catch { this.kelolaCatError = 'Terjadi kesalahan jaringan.'; }
            },
            async kelolaPeerHideSaran(name) {
                this.kelolaCatError = '';
                try {
                    const res = await fetch(this.peerDisclosureUrl(), {
                        method: 'DELETE',
                        headers: this._jsonHeaders(),
                        body: JSON.stringify({ type: this.entriFlow, peer_name: name }),
                    });
                    const d = await res.json();
                    if (!d.ok) {
                        this.kelolaCatError = d.message || 'Gagal.';
                        return;
                    }
                    const bucket = this.categoriesForJs[this.entriTargetAccountId];
                    const key = 'peer_' + this.entriFlow;
                    const nk = String(name).toLowerCase().trim();
                    if (bucket[key]) bucket[key] = bucket[key].filter(x => String(x).toLowerCase().trim() !== nk);
                } catch { this.kelolaCatError = 'Terjadi kesalahan jaringan.'; }
            },

            /* Tambah induk baru (layar 1) */
            async kelolaCatAddParent() {
                const name = this.kelolaCatNewName.trim();
                if (!name || this.kelolaCatNewLoading) return;
                this.kelolaCatNewLoading = true;
                this.kelolaCatError = '';
                try {
                    const res = await fetch(this._catUrl(null), {
                        method: 'POST',
                        headers: this._jsonHeaders(),
                        body: JSON.stringify({ name, type: this.entriFlow, parent_id: null, sort_order: 0 }),
                    });
                    const data = await res.json();
                    if (data.ok) {
                        this.categoriesForJs[this.entriTargetAccountId][this.entriFlow].push({ id: data.category.id, name: data.category.name, children: [] });
                        this.stripPeerNameFromClientState(data.category.name);
                        this.kelolaCatNewName = '';
                        this.$nextTick(() => { this.$refs.kelolaCatNameInput?.focus(); });
                    } else {
                        this.kelolaCatError = data.message || 'Gagal menambahkan.';
                    }
                } catch { this.kelolaCatError = 'Terjadi kesalahan jaringan.'; }
                this.kelolaCatNewLoading = false;
            },

            /* Simpan semua perubahan di detail (nama + subs) */
            async kelolaCatSaveDetail() {
                if (this.kelolaCatDetailSaving) return;
                this.kelolaCatDetailSaving = true;
                this.kelolaCatError = '';
                const parentId = this.kelolaCatDetailId;
                const bucket = this.categoriesForJs[this.entriTargetAccountId];
                const root = bucket[this.entriFlow].find(r => r.id === parentId);
                try {
                    /* 1. Ubah nama induk jika berubah */
                    const newName = this.kelolaCatDetailName.trim();
                    if (root && root.name !== newName) {
                        const r = await fetch(this._catUrl(parentId), { method: 'PATCH', headers: this._jsonHeaders(), body: JSON.stringify({ name: newName }) });
                        const d = await r.json();
                        if (!d.ok) throw new Error(d.message || 'Gagal menyimpan nama.');
                        if (root) root.name = newName;
                    }
                    /* 2. Hapus sub yang dihilangkan dari daftar */
                    const keepIds = this.kelolaCatDetailSubs.filter(s => !s.isNew).map(s => s.id);
                    for (const id of this.kelolaCatDetailOrigIds) {
                        if (!keepIds.includes(id)) {
                            const r = await fetch(this._catUrl(id), { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this._csrf() } });
                            const d = await r.json();
                            if (!d.ok) throw new Error(d.message || 'Gagal menghapus subkategori.');
                            if (this.entriChildId === id) this.entriChildId = '';
                        }
                    }
                    /* 3. Tambah sub baru */
                    for (const sub of this.kelolaCatDetailSubs.filter(s => s.isNew)) {
                        const r = await fetch(this._catUrl(null), { method: 'POST', headers: this._jsonHeaders(), body: JSON.stringify({ name: sub.name, type: this.entriFlow, parent_id: parentId, sort_order: 0 }) });
                        const d = await r.json();
                        if (!d.ok) throw new Error(d.message || 'Gagal menambah subkategori.');
                        sub.id = d.category.id;
                        sub.isNew = false;
                    }
                    /* 4. Update state lokal */
                    if (root) root.children = this.kelolaCatDetailSubs.map(s => ({ id: s.id, name: s.name }));
                    this.closeKelolaDetail();
                } catch (e) { this.kelolaCatError = e.message || 'Terjadi kesalahan.'; }
                this.kelolaCatDetailSaving = false;
            },

            /* Hapus induk beserta semua subnya */
            async kelolaCatDeleteParent() {
                this.kelolaCatError = '';
                const parentId = this.kelolaCatDetailId;
                const bucket = this.categoriesForJs[this.entriTargetAccountId];
                try {
                    /* Hapus semua sub yang ada di DB terlebih dahulu */
                    for (const id of this.kelolaCatDetailOrigIds) {
                        const r = await fetch(this._catUrl(id), { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this._csrf() } });
                        const d = await r.json();
                        if (!d.ok) throw new Error(d.message || 'Gagal menghapus subkategori.');
                    }
                    const r = await fetch(this._catUrl(parentId), { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this._csrf() } });
                    const d = await r.json();
                    if (!d.ok) throw new Error(d.message || 'Gagal menghapus kategori.');
                    bucket[this.entriFlow] = bucket[this.entriFlow].filter(r => r.id !== parentId);
                    if (this.entriParentId === parentId) { this.entriParentId = ''; this.entriChildId = ''; }
                    this.closeKelolaDetail();
                } catch (e) { this.kelolaCatError = e.message || 'Terjadi kesalahan.'; }
            },

            /* Sembunyikan induk */
            async kelolaCatHideParent() {
                this.kelolaCatError = '';
                const parentId = this.kelolaCatDetailId;
                try {
                    const r = await fetch(this._catUrl(parentId), { method: 'PATCH', headers: this._jsonHeaders(), body: JSON.stringify({ is_active: false }) });
                    const d = await r.json();
                    if (d.ok) {
                        const bucket = this.categoriesForJs[this.entriTargetAccountId];
                        bucket[this.entriFlow] = bucket[this.entriFlow].filter(r => r.id !== parentId);
                        if (this.entriParentId === parentId) { this.entriParentId = ''; this.entriChildId = ''; }
                        this.closeKelolaDetail();
                    } else {
                        this.kelolaCatError = d.message || 'Gagal menyembunyikan.';
                    }
                } catch { this.kelolaCatError = 'Terjadi kesalahan jaringan.'; }
            },
            entriTitle() {
                if (!this.entriFlow || !this.entriTargetAccountName) return '';
                const t = this.entriFlow === 'in' ? 'Pemasukan' : 'Pengeluaran';
                return t + ' — ' + this.entriTargetAccountName;
            },
            openEntriFlow(flow) {
                if (flow !== 'in' && flow !== 'out') return;
                if (this.tab === 'semua') {
                    this.pickAccountFlow = flow;
                    this.pickAccountOpen = true;
                    return;
                }
                const row = this.accounts.find(x => String(x.id) === String(this.tab));
                if (!row) return;
                this.beginEntri(flow, row.id, row.name);
            },
            beginEntri(flow, id, name) {
                this.pickAccountOpen = false;
                this.pickAccountFlow = null;
                this.entriFlow = flow;
                this.entriTargetAccountId = String(id);
                this.entriTargetAccountName = name;
                this.entriParentId = '';
                this.entriChildId = '';
                this.entriOpen = true;
                queueMicrotask(() => {
                    const f = this.$refs.entriForm;
                    if (!f) return;
                    const amt = f.querySelector('[name=amount]');
                    const notes = f.querySelector('[name=notes]');
                    const dt = f.querySelector('[name=posted_at]');
                    if (amt) amt.value = '';
                    if (notes) notes.value = '';
                    if (dt) dt.value = this.todayStr;
                });
            },
            selectAccountForEntri(acc) {
                if (!this.pickAccountFlow) return;
                this.beginEntri(this.pickAccountFlow, acc.id, acc.name);
            },
            cancelPickAccount() {
                this.pickAccountOpen = false;
                this.pickAccountFlow = null;
            },
            closeEntri() {
                this.entriOpen = false;
                this.entriFlow = null;
                this.entriTargetAccountId = null;
                this.entriTargetAccountName = '';
                this.entriParentId = '';
                this.entriChildId = '';
            },
         }"
         @if ($__entriReopen)
         x-init="entriOpen = true; entriFlow = @js(old('flow')); entriTargetAccountId = @js((string) old('account_id')); entriTargetAccountName = @js($__entriOldAccountName ?? '');"
         @endif
         @sencha-entri.window="openEntriFlow($event.detail.flow)">

        <nav class="sencha-keuangan-pills-bar mb-3" aria-label="Cakupan akun dashboard">
            <p class="text-xs text-muted mb-2 w-full">Pilih akun untuk saldo, ringkasan dummy, pendapatan &amp; belanja, serta budgeting.</p>
            <div class="sencha-keuangan-pills">
                <button type="button" class="sencha-keuangan-pill" :class="{ 'is-active': tab === 'semua' }" @click="tab = 'semua'">Semua akun</button>
                @foreach ($accounts as $acc)
                    <button type="button" class="sencha-keuangan-pill" :class="{ 'is-active': tab === '{{ (string) $acc->id }}' }" @click="tab = '{{ (string) $acc->id }}'">{{ $acc->name }}</button>
                @endforeach
            </div>
        </nav>

        <x-sencha-quick-actions entri-via="dashboard" />

        <x-sencha-entri-panel />

        <div class="sencha-summary-grid sencha-dash-kpi mb-6">
            <article class="sencha-card sencha-summary-card sencha-dash-kpi-card">
                <h3 class="sencha-card-title">Saldo saat ini</h3>
                <p class="sencha-card-value sencha-dash-kpi-value" x-text="fmt(balance())"></p>
                <p class="sencha-card-hint text-muted mb-0">Dari saldo awal per akun (belum termasuk jurnal).</p>
            </article>
            <article class="sencha-card sencha-summary-card sencha-dash-kpi-card">
                <h3 class="sencha-card-title">Pemasukan (bulan ini)</h3>
                <p class="sencha-card-value sencha-dash-kpi-value sencha-dash-kpi-value--in" x-text="fmt(metrics().income_month)"></p>
                <p class="sencha-card-hint text-muted mb-0"><span class="text-emerald-400/90">Dummy</span> — mengikuti transaksi tercatat nanti.</p>
            </article>
            <article class="sencha-card sencha-summary-card sencha-dash-kpi-card">
                <h3 class="sencha-card-title">Pengeluaran (bulan ini)</h3>
                <p class="sencha-card-value sencha-dash-kpi-value sencha-dash-kpi-value--out" x-text="fmt(metrics().expense_month)"></p>
                <p class="sencha-card-hint text-muted mb-0"><span class="text-red-400/90">Dummy</span> — mengikuti transaksi tercatat nanti.</p>
            </article>
            <article class="sencha-card sencha-summary-card sencha-dash-kpi-card sencha-dash-budget-card">
                <div class="sencha-dash-budget-inner">
                    <div class="sencha-dash-donut-wrap" x-bind:style="donutStyle()">
                        <div class="sencha-dash-donut-ring" aria-hidden="true"></div>
                        <div class="sencha-dash-donut-hole" aria-hidden="true"></div>
                        <span class="sencha-dash-donut-pct" x-text="Math.round(metrics().budget_used_pct) + '%'"></span>
                    </div>
                    <div class="sencha-dash-budget-copy">
                        <h3 class="sencha-card-title mb-1">Budgeting</h3>
                        <p class="sencha-dash-budget-cap text-sm text-muted mb-0">Plafon dummy: <strong class="text-gray-200" x-text="fmt(metrics().budget_cap)"></strong></p>
                        <p class="text-xs text-muted mt-2 mb-0">Persentase terpakai mengikuti akun yang dipilih (data contoh).</p>
                    </div>
                </div>
            </article>
        </div>

        <section class="sencha-card sencha-section-card sencha-flow-card mb-6">
            <div class="sencha-flow-card-head">
                <div>
                    <h3 class="sencha-section-title mb-1">Pendapatan &amp; belanja</h3>
                    <p class="text-sm text-muted mb-0">Nilai dummy mengikuti akun di atas; nanti terhubung transaksi.</p>
                </div>
                <a href="{{ route('laporan') }}" class="sencha-link text-sm shrink-0">Laporan →</a>
            </div>
            <div class="sencha-flow-split">
                <div class="sencha-flow-col sencha-flow-col--in">
                    <h4 class="sencha-flow-col-title">Pemasukan</h4>
                    <div class="sencha-keuangan-stat-list">
                        <div class="sencha-keuangan-stat-row">
                            <span class="text-muted">Minggu ini</span>
                            <span class="sencha-keuangan-stat-val sencha-keuangan-stat-val--in" x-text="fmt(flow().inc_week)"></span>
                        </div>
                        <div class="sencha-keuangan-stat-row">
                            <span class="text-muted">Bulan ini</span>
                            <span class="sencha-keuangan-stat-val sencha-keuangan-stat-val--in" x-text="fmt(flow().inc_month)"></span>
                        </div>
                        <div class="sencha-keuangan-stat-row">
                            <span class="text-muted">Tahun berjalan</span>
                            <span class="sencha-keuangan-stat-val sencha-keuangan-stat-val--in" x-text="fmt(flow().inc_ytd)"></span>
                        </div>
                    </div>
                </div>
                <div class="sencha-flow-col sencha-flow-col--out">
                    <h4 class="sencha-flow-col-title">Belanja</h4>
                    <div class="sencha-keuangan-stat-list">
                        <div class="sencha-keuangan-stat-row">
                            <span class="text-muted">Hari ini</span>
                            <span class="sencha-keuangan-stat-val sencha-keuangan-stat-val--out" x-text="fmt(flow().exp_today)"></span>
                        </div>
                        <div class="sencha-keuangan-stat-row">
                            <span class="text-muted">Minggu ini</span>
                            <span class="sencha-keuangan-stat-val sencha-keuangan-stat-val--out" x-text="fmt(flow().exp_week)"></span>
                        </div>
                        <div class="sencha-keuangan-stat-row">
                            <span class="text-muted">Bulan ini</span>
                            <span class="sencha-keuangan-stat-val sencha-keuangan-stat-val--out" x-text="fmt(flow().exp_month)"></span>
                        </div>
                        <div class="sencha-keuangan-stat-row">
                            <span class="text-muted">Tahun berjalan</span>
                            <span class="sencha-keuangan-stat-val sencha-keuangan-stat-val--out" x-text="fmt(flow().exp_ytd)"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="sencha-card sencha-dash-activity">
            <div class="sencha-dash-activity-head">
                <h3 class="sencha-section-title mb-0">Aktivitas terakhir</h3>
                <span class="text-xs text-muted">10 entri dummy</span>
            </div>
            @foreach ($groupedRecentActivities as $group)
                <h4 class="sencha-dash-activity-group-title">{{ $group['label'] }}</h4>
                <ul class="sencha-dash-activity-list">
                    @foreach ($group['items'] as $row)
                        @php
                            $amt = (float) $row['amount'];
                            $isIn = $amt >= 0;
                        @endphp
                        <li class="sencha-dash-activity-item">
                            <span class="sencha-dash-activity-icon {{ $isIn ? 'is-in' : 'is-out' }}" aria-hidden="true">
                                @if ($row['type'] === 'xfer')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 16V4M7 4L3 8M7 4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/></svg>
                                @elseif ($isIn)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
                                @endif
                            </span>
                            <div class="sencha-dash-activity-main">
                                <p class="sencha-dash-activity-title mb-0">{{ $row['title'] }}</p>
                                <p class="sencha-dash-activity-meta text-xs text-muted mb-0">{{ $row['at']->format('H:i') }} — {{ $row['detail'] }}</p>
                            </div>
                            <div class="sencha-dash-activity-amount text-right">
                                <p class="sencha-dash-activity-sum mb-0 {{ $isIn ? 'text-emerald-400' : 'text-rose-400' }}">{{ $isIn ? '+' : '' }}{{ $fmtIdr(abs($amt)) }}</p>
                                <p class="text-xs text-muted mb-0">{{ $row['category'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </section>

        <p class="text-xs text-muted mt-6 mb-0">Kelola master akun di <a href="{{ route('pengaturan.akun.index') }}" class="sencha-link">Pengaturan → Akun</a>. Data di atas sebagian contoh hingga modul transaksi aktif.</p>
    </div>
</x-app-layout>
