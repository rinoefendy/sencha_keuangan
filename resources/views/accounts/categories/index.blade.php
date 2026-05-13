<x-app-layout>
    <x-slot name="header">
        <x-sencha-settings-header>
            <div class="sencha-header-row">
                <div>
                    <h2 class="sencha-header-title mb-1">Kategori &amp; subkategori</h2>
                    <p class="text-sm text-muted mb-0">
                        <a href="{{ route('pengaturan.akun.show', $account) }}" class="sencha-link">{{ $account->name }}</a>
                        <span class="text-muted"> · </span>
                        <span class="font-mono">{{ $account->code }}</span>
                    </p>
                </div>
                <a href="{{ route('pengaturan.akun.index') }}" class="sencha-link">← Daftar akun</a>
            </div>
        </x-sencha-settings-header>
    </x-slot>

    <p class="text-sm text-muted mb-6 max-w-2xl">
        Kategori utama dan subkategori hanya berlaku untuk akun ini. Pemasukan dan pengeluaran memakai set terpisah.
        Di Dashboard, dropdown kategori mengikuti akun dan jenis entri (masuk/keluar).
        Saran menampilkan nama kategori utama yang sudah dipakai di akun aktif lain — supaya Anda bisa menyamakan penamaan (misalnya «Biaya admin» di akun A, B, dan C) dan nanti mengagregasi total lintas akun berdasarkan nama yang selaras.
        Ini matriks per akun; versi berikut bisa dihubungkan ke master kategori global agar agregasi tidak bergantung pada ejaan persis sama.
    </p>

    <div class="sencha-card mb-6">
        <h3 class="sencha-section-title mb-4" id="tambah-kategori">Tambah kategori</h3>
        <form action="{{ route('pengaturan.akun.categories.store', $account) }}" method="post" class="sencha-category-add-form">
            @csrf
            <div class="sencha-category-add-grid">
                <div>
                    <label class="sencha-field-label" for="cat_type">Jenis</label>
                    <select id="cat_type" name="type" class="sencha-field-input" required>
                        <option value="in" @selected(old('type', $preType) === 'in')>Pemasukan</option>
                        <option value="out" @selected(old('type', $preType) === 'out')>Pengeluaran</option>
                    </select>
                </div>
                <div>
                    <label class="sencha-field-label" for="cat_parent">Induk (opsional)</label>
                    <select id="cat_parent" name="parent_id" class="sencha-field-input">
                        <option value="">— Kategori utama —</option>
                        @foreach ($categories->whereNull('parent_id') as $root)
                            <option value="{{ $root->id }}"
                                    data-cat-type="{{ $root->type }}"
                                    data-root-name="{{ $root->name }}"
                                    @selected((string) old('parent_id') === (string) $root->id)>
                                {{ $root->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="sencha-field-label" for="cat_name">Nama</label>
                    <input id="cat_name" type="text" name="name" class="sencha-field-input" value="{{ old('name', $preName) }}" maxlength="120" required placeholder="Contoh: Penjualan harian" />
                </div>
                <div>
                    <label class="sencha-field-label" for="cat_sort">Urutan</label>
                    <input id="cat_sort" type="number" name="sort_order" class="sencha-field-input" value="{{ old('sort_order', 0) }}" min="0" max="32767" />
                </div>
            </div>

            <div class="sencha-cat-peer-wrap mt-4 pt-4 border-t border-[var(--billing-border)]">
                <p class="sencha-field-label mb-1">Saran induk dari akun lain</p>
                <p class="text-xs text-muted mb-3">Klik saran: jika nama induk sudah ada di akun ini, induk dipilih otomatis. Jika belum, kolom Nama diisi agar Anda bisa menambah kategori utama dulu (tanpa induk), lalu menambah subkategori. Hanya nama kategori utama (bukan subkategori) dari akun aktif lain; nama yang sudah Anda punya sebagai induk di akun ini disembunyikan dari saran.</p>
                <div id="cat_peer_chips" class="sencha-cat-peer-chips">
                    @forelse ($peerSuggestions as $s)
                        <button type="button"
                                class="sencha-cat-peer-chip"
                                data-peer-type="{{ $s->type }}"
                                data-peer-name="{{ $s->name }}">
                            <span class="sencha-cat-peer-chip-name">{{ $s->name }}</span>
                            <span class="sencha-cat-peer-chip-meta text-muted">{{ $s->type === \App\Models\Category::TYPE_IN ? 'Masuk' : 'Keluar' }} · {{ $s->from_accounts }}</span>
                        </button>
                    @empty
                        <p id="cat_peer_empty" class="text-xs text-muted mb-0">Belum ada nama kategori utama di akun lain yang bisa ditampilkan (atau semuanya sudah dipakai sebagai induk di akun ini). Tambah kategori utama di akun lain dulu, atau pastikan akun lain aktif.</p>
                    @endforelse
                </div>
                <p id="cat_peer_hint" class="text-xs text-amber-200/90 mt-3 mb-0 hidden" role="status"></p>
            </div>

            @error('name')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            @error('type')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            @error('parent_id')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            <div class="mt-4">
                <button type="submit" class="sencha-btn sencha-btn-primary">Tambahkan</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                @if ($preType || $preName)
                var formEl = document.getElementById('tambah-kategori');
                if (formEl) {
                    formEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    var nameInput = document.getElementById('cat_name');
                    if (nameInput && nameInput.value) setTimeout(function () { nameInput.focus(); }, 400);
                }
                @endif

                var typeSel = document.getElementById('cat_type');
                var parentSel = document.getElementById('cat_parent');
                var nameInput = document.getElementById('cat_name');
                var hintEl = document.getElementById('cat_peer_hint');
                if (!typeSel || !parentSel) return;

                function filterParentByType() {
                    var t = typeSel.value;
                    for (var i = 0; i < parentSel.options.length; i++) {
                        var opt = parentSel.options[i];
                        if (!opt.value) {
                            opt.hidden = false;
                            continue;
                        }
                        var ot = opt.getAttribute('data-cat-type');
                        var match = ot === t;
                        opt.hidden = !match;
                        if (!match && opt.selected) {
                            parentSel.value = '';
                        }
                    }
                    syncPeerChipVisibility();
                }

                function syncPeerChipVisibility() {
                    var t = typeSel.value;
                    document.querySelectorAll('.sencha-cat-peer-chip').forEach(function (chip) {
                        var off = chip.getAttribute('data-peer-type') !== t;
                        chip.classList.toggle('sencha-cat-peer-chip--type-off', off);
                    });
                }

                function showPeerHint(msg) {
                    if (!hintEl) return;
                    hintEl.textContent = msg;
                    hintEl.classList.remove('hidden');
                }

                function clearPeerHint() {
                    if (!hintEl) return;
                    hintEl.textContent = '';
                    hintEl.classList.add('hidden');
                }

                typeSel.addEventListener('change', function () {
                    clearPeerHint();
                    filterParentByType();
                });

                document.querySelectorAll('.sencha-cat-peer-chip').forEach(function (chip) {
                    chip.addEventListener('click', function () {
                        var name = this.getAttribute('data-peer-name');
                        var ptype = this.getAttribute('data-peer-type');
                        if (!name || !ptype) return;

                        typeSel.value = ptype;
                        filterParentByType();

                        var opt = Array.from(parentSel.options).find(function (o) {
                            return o.value && o.getAttribute('data-root-name') === name && !o.hidden;
                        });

                        clearPeerHint();

                        if (opt) {
                            parentSel.value = opt.value;
                            return;
                        }

                        parentSel.value = '';
                        if (nameInput) {
                            nameInput.value = name;
                            nameInput.focus();
                        }
                        showPeerHint('Belum ada induk «' + name + '» di akun ini. Kolom Nama sudah diisi — simpan sebagai kategori utama (kosongkan Induk), lalu tambah subkategori jika perlu.');
                    });
                });

                filterParentByType();
            });
        </script>
    @endpush

    <div class="sencha-category-two-col">
        <section class="sencha-card">
            <h3 class="sencha-section-title mb-4 text-emerald-300">Pemasukan</h3>
            @if ($rootsIn->isEmpty())
                <p class="text-sm text-muted mb-0">Belum ada kategori pemasukan.</p>
            @else
                <ul class="sencha-category-tree">
                    @foreach ($rootsIn as $root)
                        <li class="sencha-category-tree-item">
                            <div class="sencha-category-tree-row">
                                <span class="sencha-category-tree-name">{{ $root->name }}</span>
                                <form action="{{ route('pengaturan.akun.categories.destroy', [$account, $root]) }}" method="post" class="sencha-inline-form"
                                      data-sencha-confirm="Hapus kategori ini? Subkategori harus kosong.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sencha-link sencha-link-danger text-xs">Hapus</button>
                                </form>
                            </div>
                            @php $subs = $categories->where('parent_id', $root->id); @endphp
                            @if ($subs->isNotEmpty())
                                <ul class="sencha-category-subtree">
                                    @foreach ($subs as $sub)
                                        <li class="sencha-category-tree-row">
                                            <span class="sencha-category-tree-name text-muted">{{ $sub->name }}</span>
                                            <form action="{{ route('pengaturan.akun.categories.destroy', [$account, $sub]) }}" method="post" class="sencha-inline-form"
                                                  data-sencha-confirm="Hapus subkategori ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sencha-link sencha-link-danger text-xs">Hapus</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="sencha-card">
            <h3 class="sencha-section-title mb-4 text-rose-300">Pengeluaran</h3>
            @if ($rootsOut->isEmpty())
                <p class="text-sm text-muted mb-0">Belum ada kategori pengeluaran.</p>
            @else
                <ul class="sencha-category-tree">
                    @foreach ($rootsOut as $root)
                        <li class="sencha-category-tree-item">
                            <div class="sencha-category-tree-row">
                                <span class="sencha-category-tree-name">{{ $root->name }}</span>
                                <form action="{{ route('pengaturan.akun.categories.destroy', [$account, $root]) }}" method="post" class="sencha-inline-form"
                                      data-sencha-confirm="Hapus kategori ini? Subkategori harus kosong.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sencha-link sencha-link-danger text-xs">Hapus</button>
                                </form>
                            </div>
                            @php $subs = $categories->where('parent_id', $root->id); @endphp
                            @if ($subs->isNotEmpty())
                                <ul class="sencha-category-subtree">
                                    @foreach ($subs as $sub)
                                        <li class="sencha-category-tree-row">
                                            <span class="sencha-category-tree-name text-muted">{{ $sub->name }}</span>
                                            <form action="{{ route('pengaturan.akun.categories.destroy', [$account, $sub]) }}" method="post" class="sencha-inline-form"
                                                  data-sencha-confirm="Hapus subkategori ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sencha-link sencha-link-danger text-xs">Hapus</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-app-layout>
