{{-- Panel + modal entri: wajib di dalam x-data Dashboard (state: entriOpen, pickAccountOpen, dll.). --}}
<div>
    {{-- Modal: Kelola Kategori --}}
    <div class="sencha-modal-backdrop"
         x-show="kelolaCatOpen"
         x-cloak
         x-transition.opacity
         @click.self="closeKelolaKat()"
         @keydown.escape.window="kelolaCatOpen && (kelolaCatDetailId ? closeKelolaDetail() : closeKelolaKat())">
        <div class="sencha-modal-card sencha-kelola-cat-modal" role="dialog" aria-modal="true">

            {{-- ── LAYAR 1: Daftar induk ─────────────────────── --}}
            <div x-show="kelolaCatDetailId === null">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="sencha-section-title mb-0"
                            x-text="entriFlow === 'in' ? 'Kategori Pemasukan' : 'Kategori Pengeluaran'"></h3>
                        <p class="text-xs text-muted mt-0.5 mb-0" x-text="entriTargetAccountName"></p>
                    </div>
                    <button type="button" class="sencha-link text-sm" @click="closeKelolaKat()">Tutup</button>
                </div>

                <p x-show="kelolaCatError" x-text="kelolaCatError"
                   class="sencha-entri-error text-sm mb-3 rounded-md px-3 py-2"></p>

                {{-- List induk --}}
                <div class="sencha-kelola-cat-list mb-4">
                    <template x-if="kelolaRoots().length === 0">
                        <p class="text-sm text-muted mb-0">Belum ada kategori. Tambah di bawah.</p>
                    </template>
                    <template x-for="root in kelolaRoots()" :key="root.id">
                        <div class="sencha-kelola-cat-row">
                            <div class="flex-1 min-w-0">
                                <p class="sencha-kelola-cat-name mb-0 truncate" x-text="root.name"></p>
                                <p class="text-xs text-muted mb-0"
                                   x-show="root.children && root.children.length > 0"
                                   x-text="root.children.length + ' subkategori'"></p>
                            </div>
                            <button type="button"
                                    class="sencha-kelola-dotmenu"
                                    @click="openKelolaDetail(root)"
                                    title="Kelola subkategori & opsi">
                                <span>•••</span>
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Saran nama dari akun lain: tidak muncul di entri sampai «Tampilkan» --}}
                <div class="pt-3 border-t border-[var(--billing-border)]"
                     x-show="peerPoolForFlow().length > 0">
                    <p class="text-xs font-semibold text-gray-400 mb-1 uppercase tracking-wide">Saran dari akun lain</p>
                    <p class="text-xs text-muted mb-3">Secara bawaan tidak muncul sebagai chip di form entri. Pilih «Tampilkan» untuk menampilkannya.</p>

                    <div class="mb-3" x-show="peerCandidatesNotDisclosed().length > 0">
                        <p class="text-xs text-muted mb-1">Belum ditampilkan di entri:</p>
                        <ul class="sencha-kelola-peer-list space-y-1 mt-1">
                            <template x-for="peerName in peerCandidatesNotDisclosed()" :key="'h-' + peerName">
                                <li class="flex items-center justify-between gap-2 py-1 px-2 rounded-md bg-[rgba(15,23,42,0.45)]">
                                    <span class="text-sm truncate" x-text="peerName"></span>
                                    <button type="button"
                                            class="sencha-link text-xs shrink-0"
                                            @click="kelolaPeerReveal(peerName)">Tampilkan</button>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div x-show="peersForEntri().length > 0">
                        <p class="text-xs text-muted mb-1">Sudah ditampilkan di entri:</p>
                        <ul class="sencha-kelola-peer-list space-y-1 mt-1">
                            <template x-for="peerName in peersForEntri()" :key="'s-' + peerName">
                                <li class="flex items-center justify-between gap-2 py-1 px-2 rounded-md bg-[rgba(52,211,153,0.08)]">
                                    <span class="text-sm truncate text-emerald-200/90" x-text="peerName"></span>
                                    <button type="button"
                                            class="sencha-link text-xs shrink-0 text-amber-200/90"
                                            @click="kelolaPeerHideSaran(peerName)">Sembunyikan saran</button>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                {{-- Tambah induk baru --}}
                <div class="pt-3 border-t border-[var(--billing-border)]">
                    <p class="text-xs font-semibold text-gray-400 mb-2 uppercase tracking-wide">Tambah kategori baru</p>
                    <div class="flex gap-2">
                        <input type="text"
                               class="sencha-field-input sencha-field-input--sm flex-1"
                               x-model="kelolaCatNewName"
                               placeholder="Nama kategori"
                               @keydown.enter="kelolaCatAddParent()"
                               x-ref="kelolaCatNameInput" />
                        <button type="button"
                                class="sencha-btn sencha-btn-primary py-1.5 px-3 text-sm shrink-0"
                                @click="kelolaCatAddParent()"
                                :disabled="kelolaCatNewLoading || !kelolaCatNewName.trim()">
                            <span x-show="!kelolaCatNewLoading">+ Tambah</span>
                            <span x-show="kelolaCatNewLoading">…</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ── LAYAR 2: Detail per-induk (seperti foto) ──── --}}
            <div x-show="kelolaCatDetailId !== null">
                {{-- Header --}}
                <div class="flex items-center gap-3 mb-4">
                    <button type="button" class="sencha-kelola-back-btn" @click="closeKelolaDetail()" title="Kembali ke daftar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    </button>
                    <div class="flex-1 min-w-0">
                        <h3 class="sencha-section-title mb-0 truncate" x-text="kelolaCatDetailName || 'Detail'"></h3>
                        <p class="text-xs text-muted mt-0.5 mb-0"
                           x-text="(entriFlow === 'in' ? 'Pemasukan' : 'Pengeluaran') + ' · ' + entriTargetAccountName"></p>
                    </div>
                </div>

                <p x-show="kelolaCatError" x-text="kelolaCatError"
                   class="sencha-entri-error text-sm mb-3 rounded-md px-3 py-2"></p>

                {{-- Nama induk (editable) --}}
                <div class="mb-4">
                    <label class="sencha-field-label text-xs mb-1 block">Nama kategori</label>
                    <div class="flex gap-2 items-center">
                        <input type="text"
                               class="sencha-field-input flex-1"
                               x-model="kelolaCatDetailName"
                               placeholder="Nama kategori" />
                        {{-- tombol [+] tambah subkategori --}}
                        <button type="button"
                                class="sencha-kelola-add-sub-btn"
                                @click="kelolaCatDetailSubs.push({id:null,name:'',isNew:true}); $nextTick(()=>{ const inputs=document.querySelectorAll('.kelola-sub-input'); if(inputs.length) inputs[inputs.length-1].focus(); })"
                                title="Tambah subkategori">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Daftar subkategori --}}
                <div class="sencha-kelola-cat-list mb-4">
                    <template x-if="kelolaCatDetailSubs.length === 0">
                        <p class="text-xs text-muted mb-0">Belum ada subkategori. Klik + untuk menambah.</p>
                    </template>
                    <template x-for="(sub, idx) in kelolaCatDetailSubs" :key="idx">
                        <div class="sencha-kelola-cat-row" :class="sub.isNew ? 'sencha-kelola-cat-row--new' : ''">
                            <input type="text"
                                   class="kelola-sub-input sencha-field-input sencha-field-input--sm flex-1"
                                   x-model="sub.name"
                                   :placeholder="'Nama subkategori ' + (idx + 1)"
                                   @keydown.enter="$event.preventDefault()"
                                   x-init="sub.isNew && $el.focus()" />
                            <button type="button"
                                    class="sencha-kelola-remove-sub-btn"
                                    @click="kelolaCatRemoveSub(idx)"
                                    title="Hapus baris ini">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/></svg>
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Footer aksi --}}
                <div class="sencha-kelola-detail-footer">
                    <button type="button"
                            class="sencha-kelola-footer-btn sencha-kelola-footer-btn--danger"
                            @click="kelolaCatDeleteParent()">Hapus</button>
                    <button type="button"
                            class="sencha-kelola-footer-btn"
                            @click="closeKelolaDetail()">Batal</button>
                    <button type="button"
                            class="sencha-kelola-footer-btn sencha-kelola-footer-btn--primary"
                            @click="kelolaCatSaveDetail()"
                            :disabled="kelolaCatDetailSaving">
                        <span x-show="!kelolaCatDetailSaving">Simpan</span>
                        <span x-show="kelolaCatDetailSaving">…</span>
                    </button>
                    <button type="button"
                            class="sencha-kelola-footer-btn sencha-kelola-footer-btn--mute"
                            @click="kelolaCatHideParent()">Sembunyikan</button>
                </div>
            </div>

        </div>
    </div>

    <div class="sencha-modal-backdrop"
         x-show="pickAccountOpen"
         x-cloak
         x-transition.opacity
         @click.self="cancelPickAccount()"
         @keydown.escape.window="pickAccountOpen && cancelPickAccount()">
        <div class="sencha-modal-card" role="dialog" aria-modal="true" aria-labelledby="pick-acct-title">
            <h3 id="pick-acct-title" class="sencha-section-title mb-1" x-text="pickAccountFlow === 'in' ? 'Pilih akun untuk pemasukan' : 'Pilih akun untuk pengeluaran'"></h3>
            <p class="text-sm text-muted mb-4">Pilih bucket akun tujuan entri.</p>
            <ul class="sencha-modal-account-list mb-4">
                <template x-for="acc in accounts" :key="acc.id">
                    <li>
                        <button type="button"
                                class="sencha-modal-account-btn"
                                @click="selectAccountForEntri(acc)"
                                x-text="acc.name"></button>
                    </li>
                </template>
            </ul>
            <button type="button" class="sencha-btn" @click="cancelPickAccount()">Batal</button>
        </div>
    </div>

    <section class="sencha-card sencha-entri-panel mb-6"
             x-show="entriOpen"
             x-cloak
             x-transition>
        <div class="sencha-entri-panel-head">
            <h3 class="sencha-section-title mb-0" x-text="entriTitle()"></h3>
            <button type="button" class="sencha-link shrink-0" @click="closeEntri()">Tutup</button>
        </div>
        <p class="text-sm text-muted mb-4">
            <span x-show="rootsForEntri().length > 0">Pilih kategori; subkategori tampil jika sudah dibuat di Pengaturan.</span>
            <span x-show="rootsForEntri().length === 0">Belum ada kategori untuk akun ini pada jenis entri ini.</span>
        </p>
        <form method="post"
              x-ref="entriForm"
              action="{{ route('dashboard.entri.store') }}"
              class="sencha-entri-form">
            @csrf
            <input type="hidden" name="flow" x-bind:value="entriFlow" />
            <input type="hidden" name="account_id" x-bind:value="entriTargetAccountId" />
            <input type="hidden" name="category_id" x-bind:value="effectiveCategoryId()" />
            <div class="sencha-entri-fields">
                <div>
                    <label class="sencha-field-label" for="entri_posted_at">Tanggal</label>
                    <input id="entri_posted_at"
                           class="sencha-field-input"
                           type="date"
                           name="posted_at"
                           value="{{ old('posted_at', now()->toDateString()) }}"
                           required />
                </div>
                <div>
                    <label class="sencha-field-label" for="entri_amount">Nominal (Rp)</label>
                    <input id="entri_amount"
                           class="sencha-field-input"
                           type="number"
                           name="amount"
                           min="0.01"
                           step="0.01"
                           placeholder="Contoh: 150000"
                           value="{{ old('amount') }}"
                           required />
                </div>
                <div>
                    <label class="sencha-field-label" for="entri_notes">Keterangan</label>
                    <textarea id="entri_notes"
                              class="sencha-field-input sencha-field-input--textarea"
                              name="notes"
                              rows="3"
                              placeholder="Opsional">{{ old('notes') }}</textarea>
                </div>
                <div x-show="rootsForEntri().length === 0" class="sencha-entri-empty-cat">
                    <button type="button" class="sencha-link" @click="openKelolaKat()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:-1px;margin-right:3px"><path d="M12 5v14M5 12h14"/></svg>
                        Tambah kategori <span x-text="entriFlow === 'in' ? 'pemasukan' : 'pengeluaran'"></span>
                    </button>
                </div>
                <div x-show="rootsForEntri().length > 0">
                    <div class="flex items-center justify-between mb-1">
                        <label class="sencha-field-label mb-0" for="entri_parent_cat">Kategori</label>
                        <button type="button"
                                @click="openKelolaKat()"
                                class="sencha-link text-xs flex items-center gap-1"
                                title="Tambah, ubah, atau hapus kategori">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2"/></svg>
                            Kelola
                        </button>
                    </div>
                    <select id="entri_parent_cat"
                            class="sencha-field-input"
                            x-model="entriParentId"
                            @change="entriChildId = ''"
                            :required="rootsForEntri().length > 0">
                        <option value="">— Pilih kategori —</option>
                        <template x-for="r in rootsForEntri()" :key="r.id">
                            <option :value="r.id" x-text="r.name"></option>
                        </template>
                    </select>
                    <div x-show="peersForEntri().length > 0" class="mt-2">
                        <p class="text-xs text-muted mb-1">Dari akun lain — belum ada di sini:</p>
                        <div class="flex flex-wrap gap-1">
                            <template x-for="peerName in peersForEntri()" :key="peerName">
                                <button type="button"
                                        @click="openKelolaKat(peerName)"
                                        class="sencha-cat-peer-chip sencha-cat-peer-chip--add"
                                        :title="'Tambah «' + peerName + '» ke akun ini'">
                                    <span>+</span>
                                    <span x-text="peerName"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
                <div x-show="childrenForEntri().length > 0">
                    <label class="sencha-field-label" for="entri_child_cat">Subkategori</label>
                    <select id="entri_child_cat" class="sencha-field-input" x-model="entriChildId">
                        <option value="">Gunakan kategori utama</option>
                        <template x-for="c in childrenForEntri()" :key="c.id">
                            <option :value="c.id" x-text="c.name"></option>
                        </template>
                    </select>
                </div>
            </div>
            @error('account_id')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            @error('flow')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            @error('category_id')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            @error('posted_at')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            @error('amount')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            @error('notes')
                <p class="sencha-entri-error text-sm mt-2 mb-0">{{ $message }}</p>
            @enderror
            <div class="sencha-entri-actions">
                <button type="button" class="sencha-btn" @click="closeEntri()">Batal</button>
                <button type="submit"
                        class="sencha-btn sencha-btn-primary"
                        :disabled="rootsForEntri().length === 0 || !effectiveCategoryId()">Simpan</button>
            </div>
        </form>
    </section>
</div>
