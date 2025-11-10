@extends('layouts.app')

@section('title', 'Produksi • Cutting Baru')

@push('head')
<style>
  .card{background:var(--card);border:1px solid var(--line);border-radius:14px}
  .mono{font-variant-numeric:tabular-nums;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,Monaco,"Liberation Mono",monospace}
  .required::after{content:'*';color:#f87171;margin-left:3px}
  .help{color:var(--muted);font-size:.85rem}

  /* Item input group */
  .ig{display:flex;align-items:center;border:1px solid var(--line);border-radius:.5rem;overflow:hidden;background:var(--card)}
  .ig-pre{padding:.45rem .55rem;border-right:1px solid var(--line);opacity:.9;font-weight:600;letter-spacing:.2px}
  .ig input{border:0;background:transparent;padding:.45rem .6rem;color:inherit;width:100%}
  .ig input:focus{outline:none;box-shadow:none}

  /* Mobile: sembunyikan kolom kain */
  @media (max-width:640px){
    .col-uom,.col-fabric,.col-actions{display:none!important}
    .lines-table td,.lines-table th{padding:.5rem .6rem}
  }

  /* Autocomplete portal (anti-overlap) */
  .ac-portal{
    position:fixed;background:var(--card);border:1px solid var(--line);border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,.25);max-height:260px;overflow:auto;z-index:100000;display:none
  }
  .ac-item{padding:.5rem .65rem;display:flex;align-items:center;gap:.5rem;cursor:pointer;
    border-bottom:1px solid rgba(255,255,255,.06)}
  .ac-item:last-child{border-bottom:0}
  .ac-item .base{font-weight:600;letter-spacing:.3px}
  .ac-item.active,.ac-item:hover{background:rgba(148,163,184,.10)}
  .is-invalid{border-color:#f87171!important}
  .invalid-feedback{display:block;font-size:.8rem;color:#fca5a5}
</style>
@endpush

@section('content')
  {{-- HEADER --}}
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div class="d-flex align-items-center gap-2">
      <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
            style="width:36px;height:36px;background:rgba(59,130,246,.15);border:1px solid rgba(59,130,246,.35)">
        <i class="bi bi-scissors"></i>
      </span>
      <div>
        <h1 class="h5 mb-0">Cutting Baru</h1>
        <small class="text-muted">Buat dokumen cutting & hasil bundling</small>
      </div>
    </div>
    <a href="{{ route('cutting.index') }}" class="btn btn-outline-light">
      <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
  </div>

  {{-- INFO LOT (mobile) --}}
  @php
    $lotObj    = optional($lots)->firstWhere('code', $selectedLot ?? '');
    $remainSel = (float) ($lotObj->stock_qty ?? ($lotObj->stock_remain ?? 0));
    $uomSel    = $lotObj->unit ?? ($lotObj->item?->uom ?? 'kg');
  @endphp
  <div class="col-12 d-sm-none">
    <div class="card mb-2">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <div class="small text-muted">LOT Terpilih</div>
          <div class="mono">{{ $selectedLot ?: '—' }}</div>
        </div>
        <a href="{{ route('cutting.create') }}" class="btn btn-outline-secondary btn-sm">Ganti LOT</a>
      </div>
    </div>
  </div>

  <form action="{{ route('cutting.store') }}" method="POST" class="card" id="cuttingForm">
    @csrf
    <div class="card-body">
      <div class="row g-3">
        {{-- Selalu tampil --}}
        <div class="col-12 col-md-3">
          <label class="form-label required">PIC</label>
          <select name="pic_code" class="form-select" required>
            <option value="">— Pilih PIC —</option>
            @foreach ($employees as $e)
              <option value="{{ $e->code }}" @selected(old('pic_code')===$e->code)>{{ $e->name }} ({{ $e->code }})</option>
            @endforeach
          </select>
        </div>

        <div class="col-12 col-md-2">
          <label class="form-label required">Tanggal</label>
          <input type="date" name="date_start" value="{{ old('date_start', now()->toDateString()) }}" class="form-control" required>
        </div>

        {{-- Desktop only: detail kain --}}
        <div class="col-md-3 d-none d-md-block">
          <label class="form-label required">LOT Kain</label>
          <select name="lot_code" id="lotSelect" class="form-select" required>
            @foreach ($lots as $lot)
              @php
                $remain = (float) ($lot->stock_qty ?? $lot->stock_remain ?? 0);
                $lotItemCode = $lot->item_code ?? '';
              @endphp
              <option value="{{ $lot->code }}"
                      data-qty="{{ $remain }}"
                      data-unit="{{ $lot->unit }}"
                      data-itemcode="{{ $lotItemCode }}"
                      @selected(old('lot_code', $selectedLot) === $lot->code)>
                {{ \Illuminate\Support\Carbon::parse($lot->date)->format('Y-m-d') }}
                • {{ $lot->code }} — {{ $lotItemCode }}
                • Sisa: {{ number_format($remain, 3, ',', '.') }} {{ $lot->unit }}
              </option>
            @endforeach
          </select>
          <div class="help mt-1">Hanya LOT dengan stok &gt; 0 yang ditampilkan.</div>
        </div>

        <div class="col-md-2 d-none d-md-block">
          <label class="form-label required">Qty Kain</label>
          <input type="number" step="0.001" min="0.001" name="qty_used" id="qtyUsed" class="form-control mono" readonly required placeholder="—">
          <div class="help mt-1">Auto dari LOT terpilih</div>
        </div>

        <div class="col-md-2 d-none d-md-block">
          <label class="form-label required">UOM</label>
          <input type="text" name="unit" id="unitUsed" class="form-control" readonly required placeholder="—">
        </div>

        <div class="col-12 d-none d-md-block">
          <label class="form-label">Catatan</label>
          <textarea name="note" rows="2" class="form-control" placeholder="Keterangan tambahan">{{ old('note') }}</textarea>
        </div>
      </div>

      <hr class="my-4 border-secondary">

      {{-- ======== HASIL CUTTING ======== --}}
      <div class="d-flex align-items-center justify-content-between mb-2">
        <h6 class="mb-0">Hasil Cutting</h6>
        <button type="button" id="addRow" class="btn btn-outline-light btn-sm">
          <i class="bi bi-plus-lg me-1"></i> Tambah Baris
        </button>
      </div>

      <div class="table-responsive">
        <table class="table align-middle lines-table mb-0">
          <thead>
            <tr>
              <th class="sticky">Barang Jadi (prefix <b>BSJ-</b> + ketik suffix, mis. <b>K7BLK</b>)</th>
              <th class="sticky text-end">Qty Item</th>
              <th class="sticky col-uom">UOM</th>
              <th class="sticky text-end col-fabric">Qty Bahan (kg)</th>
              <th class="sticky col-actions" style="width:1%"></th>
            </tr>
          </thead>
          <tbody id="linesBody">
            <tr>
              <td>
                <div class="ig">
                  <span class="ig-pre mono">BSJ-</span>
                  <input type="text" class="item-base form-control" placeholder="K7BLK" autocomplete="off" required>
                </div>
                {{-- server menerima gabungan: BSJ- + base --}}
                <input type="hidden" name="lines[0][item_code]" class="item-code">
              </td>

              <td class="text-end">
                <input type="number" step="0.001" min="0.001"
                       name="lines[0][qty_used]" class="form-control mono qty-item"
                       inputmode="decimal" placeholder="0.000" required>
              </td>

              <td class="col-uom">
                <input type="text" name="lines[0][unit]" class="form-control uom-input" value="pcs" disabled>
                <input type="hidden" name="lines[0][unit]" class="uom-hidden" value="pcs">
              </td>

              <td class="text-end col-fabric">
                <input type="number" step="0.001" min="0"
                       name="lines[0][fabric_qty_view]" class="form-control mono fabric-qty" value="0" disabled>
                <input type="hidden" name="lines[0][fabric_qty]" class="fabric-qty-hidden" value="0">
                <input type="hidden" name="lines[0][fabric_unit]" class="fabric-unit" value="kg">
              </td>

              <td class="col-actions">
                <button type="button" class="btn btn-outline-danger btn-sm btnRemove" title="Hapus">
                  <i class="bi bi-x"></i>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <small class="text-muted d-block mt-1">
        • <b>Enter</b> pada tabel = tambah baris (tidak submit).<br>
        • Ketik suffix (mis. <b>K7BLK</b>) — sistem akan mengirim <b>BSJ-K7BLK</b>.<br>
        • Sugesti & validasi hanya untuk <b>Barang Jadi</b> (tanpa BKU/FLC) dan mengikuti warna LOT.
      </small>
    </div>

    <div class="card-footer text-end">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i> Simpan Cutting
      </button>
    </div>
  </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  // ===================== DATASET =====================
  // Idealnya kirim dari controller: Item::where('code','like','BSJ-%')->get(['code','uom'])
  const RAW_ITEMS = [
    @foreach ($items as $it)
      { code:@json($it->code), uom:@json($it->uom ?? 'pcs') },
    @endforeach
  ];
  function isBahanBaku(code){
    if(!code) return false;
    if(/^BKU\-/i.test(code)) return true;
    const base = String(code).replace(/^BSJ\-|^BKU\-/i,'');
    if(/^FLC/i.test(base)) return true; // contoh FLC280BLK
    return false;
  }
  // Build base list unik hanya BSJ-
  const BJD_BASES = (() => {
    const set = new Set(), arr=[];
    for(const it of RAW_ITEMS){
      if(isBahanBaku(it.code)) continue;
      if(!/^BSJ\-/i.test(it.code)) continue;
      const base = it.code.replace(/^BSJ\-/i,'').toUpperCase();
      if(set.has(base)) continue;
      set.add(base);
      arr.push({ base, uom: it.uom || 'pcs' });
    }
    return arr;
  })();

  // ===================== ELEMENTS =====================
  const lotSelect  = document.getElementById('lotSelect');
  const qtyHeader  = document.getElementById('qtyUsed');
  const unitHeader = document.getElementById('unitUsed');
  const linesBody  = document.getElementById('linesBody');
  const addRowBtn  = document.getElementById('addRow');
  const form       = document.getElementById('cuttingForm');

  // ================ FILTER by warna LOT + query ================
  function extractLotColor(){
    const opt = lotSelect?.selectedOptions?.[0];
    const itemcode = opt?.dataset?.itemcode || ''; // ex: FLC280BLK
    const m = itemcode.match(/([A-Z]{3})$/);
    return m ? m[1] : ''; // BLK, NAV, dll
  }
  function filterByColorAndQuery(q){
    const color = extractLotColor();
    const qq = (q||'').trim().toUpperCase();
    const res=[], seen=new Set();
    for(const it of BJD_BASES){
      const suf = (it.base.match(/([A-Z]{3})$/) || [,''])[1];
      if(color && suf !== color) continue;
      if(!qq || it.base.startsWith(qq) || it.base.includes(qq)){
        if(!seen.has(it.base)){ res.push(it); seen.add(it.base); }
      }
      if(res.length>=50) break;
    }
    return res;
  }

  // ================== AUTOCOMPLETE PORTAL ==================
  let portal = document.getElementById('ac-portal');
  if(!portal){
    portal = document.createElement('div');
    portal.id='ac-portal'; portal.className='ac-portal';
    document.body.appendChild(portal);
  }
  let active = null; // { baseInput, hidden, uomInput, uomHidden, list, cursor }

  function renderPortal(list){
    portal.innerHTML = '';
    if(list.length===0){
      const empty=document.createElement('div');
      empty.className='ac-item'; empty.style.opacity=.65;
      empty.textContent='Tidak ada Barang Jadi yang cocok';
      portal.appendChild(empty); return;
    }
    list.forEach((it,idx)=>{
      const div=document.createElement('div');
      div.className='ac-item';
      div.innerHTML = `<div class="base">BSJ-${it.base}</div>`;
      div.addEventListener('mousedown',(e)=>{ e.preventDefault(); choose(idx); });
      portal.appendChild(div);
    });
  }
  function openPortalFor(input, list){
    renderPortal(list);
    const rect = input.getBoundingClientRect(), gap=4;
    portal.style.left = `${rect.left}px`;
    portal.style.top  = `${rect.bottom+gap}px`;
    portal.style.width= `${rect.width}px`;
    portal.style.display='block';
    setActive(-1);
  }
  function closePortal(){ portal.style.display='none'; if(active) active.cursor=-1; active=null; }
  function setActive(i){
    [...portal.querySelectorAll('.ac-item')].forEach((el,idx)=> el.classList.toggle('active', idx===i));
    if(active) active.cursor=i;
  }
  function choose(i){
    if(!active || i<0 || i>=active.list.length) return;
    const it = active.list[i];
    active.baseInput.value = it.base;             // user lihat suffix saja
    active.hidden.value    = `BSJ-${it.base}`;    // server terima full
    if(active.uomInput)  active.uomInput.value  = it.uom || 'pcs';
    if(active.uomHidden) active.uomHidden.value = it.uom || 'pcs';
    closePortal();
    active.baseInput.closest('tr')?.querySelector('.qty-item')?.focus();
  }
  function reposition(){
    if(!active) return;
    const rect = active.baseInput.getBoundingClientRect(), gap=4;
    portal.style.left = `${rect.left}px`;
    portal.style.top  = `${rect.bottom+gap}px`;
    portal.style.width= `${rect.width}px`;
  }
  window.addEventListener('scroll', reposition, true);
  window.addEventListener('resize', reposition);

  // ================== WIRING PER ROW ==================
  function buildAutocomplete(row){
    const baseInput = row.querySelector('.item-base'); // hanya suffix
    const hidden    = row.querySelector('.item-code');
    const uomInput  = row.querySelector('.uom-input');
    const uomHidden = row.querySelector('.uom-hidden');
    if(!baseInput || !hidden) return;

    baseInput.addEventListener('input', ()=>{
      hidden.value='';
      const list = filterByColorAndQuery(baseInput.value);
      active = { baseInput, hidden, uomInput, uomHidden, list, cursor:-1 };
      openPortalFor(baseInput, list);
      clearRowError(row);
    });
    baseInput.addEventListener('focus', ()=>{
      const list = filterByColorAndQuery(baseInput.value);
      active = { baseInput, hidden, uomInput, uomHidden, list, cursor:-1 };
      openPortalFor(baseInput, list);
    });
    baseInput.addEventListener('blur', ()=> setTimeout(closePortal, 120));
    baseInput.addEventListener('keydown', (e)=>{
      const isOpen = portal.style.display==='block';
      // ENTER = tambah baris (bukan submit)
      if(e.key==='Enter'){
        e.preventDefault();
        addRow();
        focusLastBaseInput();
        return;
      }
      // → = pilih item teratas/ter-highlight
      if(e.key==='ArrowRight'){
        if(!isOpen){
          const list = filterByColorAndQuery(baseInput.value);
          active = { baseInput, hidden, uomInput, uomHidden, list, cursor:-1 };
          openPortalFor(baseInput, list);
        }
        e.preventDefault();
        if(active.list.length>0){
          if(active.cursor<0) choose(0); else choose(active.cursor);
        }
        return;
      }
      if(!isOpen) return;
      if(!active) return;
      const max = active.list.length-1;
      if(e.key==='ArrowDown'){ e.preventDefault(); setActive(active.cursor < max ? active.cursor+1 : 0); }
      else if(e.key==='ArrowUp'){ e.preventDefault(); setActive(active.cursor > 0 ? active.cursor-1 : max); }
      else if(e.key==='Escape'){ closePortal(); }
    });
  }

  function wireEnterAddEveryInput(row){
    row.querySelectorAll('input').forEach(inp=>{
      inp.addEventListener('keydown',(e)=>{
        if(e.key==='Enter'){
          e.preventDefault();
          addRow();
          focusLastBaseInput();
        }
      });
    });
  }

  function wireQtyDistribution(row){
    row.querySelectorAll('.qty-item').forEach(inp=>{
      inp.addEventListener('input', recalcFabricDistribution, {passive:true});
    });
  }

  function wireRemove(row){
    row.querySelector('.btnRemove')?.addEventListener('click', ()=>{
      row.remove(); recalcFabricDistribution();
    });
  }

  function wireRow(row){
    buildAutocomplete(row);
    wireEnterAddEveryInput(row);
    wireQtyDistribution(row);
    wireRemove(row);
  }

  function focusLastBaseInput(){
    const rows = linesBody.querySelectorAll('tr');
    rows[rows.length-1]?.querySelector('.item-base')?.focus();
  }

  // ============== ADD ROW ==============
  function addRow(){
    const i = linesBody.querySelectorAll('tr').length;
    const tr = document.createElement('tr');
    tr.innerHTML = `
<td>
  <div class="ig">
    <span class="ig-pre mono">BSJ-</span>
    <input type="text" class="item-base form-control" placeholder="K7BLK" autocomplete="off" required>
  </div>
  <input type="hidden" name="lines[${i}][item_code]" class="item-code">
</td>
<td class="text-end">
  <input type="number" step="0.001" min="0.001" name="lines[${i}][qty_used]" class="form-control mono qty-item" inputmode="decimal" placeholder="0.000" required>
</td>
<td class="col-uom">
  <input type="text" name="lines[${i}][unit]" class="form-control uom-input" value="pcs" disabled>
  <input type="hidden" name="lines[${i}][unit]" class="uom-hidden" value="pcs">
</td>
<td class="text-end col-fabric">
  <input type="number" step="0.001" min="0" name="lines[${i}][fabric_qty_view]" class="form-control mono fabric-qty" value="0" disabled>
  <input type="hidden" name="lines[${i}][fabric_qty]" class="fabric-qty-hidden" value="0">
  <input type="hidden" name="lines[${i}][fabric_unit]" class="fabric-unit" value="kg">
</td>
<td class="col-actions">
  <button type="button" class="btn btn-outline-danger btn-sm btnRemove" title="Hapus"><i class="bi bi-x"></i></button>
</td>`;
    linesBody.appendChild(tr);
    tr.querySelector('.fabric-unit').value = (unitHeader?.value || 'kg');
    wireRow(tr);
    recalcFabricDistribution();
  }

  // ============== FABRIC DISTRIBUTION ==============
  function syncFabricHidden(row){
    const view = row.querySelector('.fabric-qty');
    const hid  = row.querySelector('.fabric-qty-hidden');
    if(view && hid) hid.value = view.value || 0;
  }
  function recalcFabricDistribution(){
    const headerKg = parseFloat(qtyHeader?.value || 0);
    const qtyInputs = [...linesBody.querySelectorAll('.qty-item')];
    const fabInputs = [...linesBody.querySelectorAll('.fabric-qty')];
    const total = qtyInputs.reduce((s,el)=> s+(parseFloat(el.value||0)||0), 0);

    if(!isFinite(headerKg) || headerKg<=0 || total<=0){
      fabInputs.forEach(x=>{ x.value=0; syncFabricHidden(x.closest('tr')); });
      return;
    }
    qtyInputs.forEach((el,idx)=>{
      const q = parseFloat(el.value||0)||0;
      let share = (q/total)*headerKg;
      share = Math.round(share*1000)/1000;
      fabInputs[idx].value = share;
      const tr = fabInputs[idx].closest('tr');
      const fu = tr.querySelector('.fabric-unit');
      if(fu) fu.value = (unitHeader?.value || 'kg');
      syncFabricHidden(tr);
    });
    const sum = fabInputs.reduce((s,x)=> s+(parseFloat(x.value||0)||0), 0);
    const diff = Math.round((headerKg - sum)*1000)/1000;
    if(Math.abs(diff)>0 && fabInputs.length>0){
      const last=fabInputs[fabInputs.length-1];
      last.value = Math.max(0,(parseFloat(last.value||0)||0)+diff);
      syncFabricHidden(last.closest('tr'));
    }
  }

  // ============== LOT HEADER INIT ==============
  function applyLotToHeader(){
    const opt = lotSelect?.selectedOptions?.[0];
    if(!opt) return;
    const lotQty  = parseFloat(opt.dataset.qty || 0);
    const lotUnit = opt.dataset.unit || '';
    qtyHeader.value  = (isFinite(lotQty)&&lotQty>0) ? lotQty : '';
    unitHeader.value = lotUnit || 'kg';
    linesBody.querySelectorAll('.fabric-unit').forEach(h => h.value = unitHeader.value);
    recalcFabricDistribution();
  }
  document.getElementById('qtyUsed')?.addEventListener('input', recalcFabricDistribution);
  document.getElementById('lotSelect')?.addEventListener('change', ()=>{
    applyLotToHeader();
    if(active){ const list = filterByColorAndQuery(active.baseInput.value); active.list=list; renderPortal(list); setTimeout(reposition,0); }
  });
  if (document.getElementById('lotSelect')?.value) applyLotToHeader();

  // ============== AUTO-MAP & VALIDASI SUBMIT ==============
  function findBaseUnique(base){
    const b = (base||'').trim().toUpperCase();
    if(!b) return null;
    const list = BJD_BASES.filter(it => it.base === b);
    return list.length===1 ? list[0] : null;
  }
  function automapRow(row){
    const baseInput = row.querySelector('.item-base');
    const hidden    = row.querySelector('.item-code');
    const uomInput  = row.querySelector('.uom-input');
    const uomHidden = row.querySelector('.uom-hidden');
    if(!baseInput || !hidden) return false;
    const picked = findBaseUnique(baseInput.value);
    if(!picked) return false;
    hidden.value = `BSJ-${picked.base}`;
    if(uomInput)  uomInput.value  = picked.uom || 'pcs';
    if(uomHidden) uomHidden.value = picked.uom || 'pcs';
    return true;
  }
  function markRowError(row, msg){
    const inp = row.querySelector('.item-base');
    if(!inp) return;
    inp.classList.add('is-invalid');
    if(!row.querySelector('.invalid-feedback')){
      const fb=document.createElement('div');
      fb.className='invalid-feedback';
      fb.textContent = msg || 'Isi suffix Barang Jadi yang valid (tanpa BKU/FLC).';
      inp.insertAdjacentElement('afterend', fb);
    }
  }
  function clearRowError(row){
    const inp = row.querySelector('.item-base');
    inp?.classList.remove('is-invalid');
    const fb=row.querySelector('.invalid-feedback'); fb?.remove();
  }
  // blur: automap
  linesBody.querySelectorAll('.item-base').forEach(inp=>{
    inp.addEventListener('blur', ()=> automapRow(inp.closest('tr')));
    inp.addEventListener('input', ()=> clearRowError(inp.closest('tr')));
  });

  // cegah Enter submit tak sengaja saat di tabel
  form.addEventListener('keydown', (e)=>{
    if(e.key==='Enter' && e.target?.closest('#linesBody')){
      e.preventDefault();
    }
  });

  // submit: automap massal + blokir kalau masih kosong
  form.addEventListener('submit', (e)=>{
    let ok = true;
    const rows = linesBody.querySelectorAll('tr');
    rows.forEach(tr=>{
      const hidden = tr.querySelector('.item-code');
      if(!hidden?.value){
        if(!automapRow(tr)){
          ok=false; markRowError(tr, 'Pilih/ketik suffix Barang Jadi yang valid.');
        }
      }
    });
    if(!ok){
      e.preventDefault();
      document.querySelector('#linesBody .item-base.is-invalid')?.scrollIntoView({behavior:'smooth', block:'center'});
    }
  }, {passive:false});

  // init row pertama
  [...linesBody.querySelectorAll('tr')].forEach(wireRow);

  // tombol tambah baris
  addRowBtn?.addEventListener('click', ()=>{ addRow(); focusLastBaseInput(); });
});
</script>
@endpush
