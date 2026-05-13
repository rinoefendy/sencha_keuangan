{{-- Panel + modal entri: wajib di dalam x-data Dashboard (state: entriOpen, pickAccountOpen, dll.). --}}
<div>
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
                    <a class="sencha-link" :href="categorySettingsUrl()">Kelola kategori di Pengaturan →</a>
                </div>
                <div x-show="rootsForEntri().length > 0">
                    <label class="sencha-field-label" for="entri_parent_cat">Kategori</label>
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
