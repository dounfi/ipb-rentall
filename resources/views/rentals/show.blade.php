@extends('layouts.app')
@section('title', 'Detail Rental')

@section('content')
<div class="container py-4" style="max-width:800px;">
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('rentals.index') }}" class="btn btn-sm btn-outline-navy" style="border-radius:10px; width:36px; height:36px; padding:0; display:flex; align-items:center; justify-content:center;">
      <i class="mdi mdi-arrow-left"></i>
    </a>
    <div class="flex-1">
      <h5 style="font-weight:800; color:var(--ipb-navy); margin:0;">Detail Rental</h5>
      <p style="font-size:12px; color:#7a8fa0; margin:0;">#{{ $rental->id }}</p>
    </div>
    <span class="badge {{ $rental->statusBadge }}" style="border-radius:10px; font-size:13px; font-weight:600; padding:8px 14px;">{{ $rental->statusLabel }}</span>
  </div>

  {{-- ── Stepper ── --}}
  <div class="ipb-card p-4 mb-4">
    <div class="stepper-track mb-3" style="height:6px;">
      <div class="stepper-fill stepper-fill-active" style="width:{{ $rental->stepperProgress }}%;"></div>
    </div>
    <div class="d-flex justify-content-between">
      @foreach(['Permintaan','DP Dibayar','Aktif','Selesai'] as $i => $step)
      @php
        $stepStatus = ['pending','dp_paid','active','finished'];
        $done = array_search($rental->status, $stepStatus) >= $i;
      @endphp
      <div class="text-center" style="font-size:11px; {{ $done ? 'color:var(--ipb-green); font-weight:600;' : 'color:#7a8fa0;' }}">
        <span class="{{ $done ? 'step-dot-done' : 'step-dot-pending' }}" style="display:block; margin:0 auto 4px;"></span>
        {{ $step }}
      </div>
      @endforeach
    </div>
  </div>

  <div class="row g-4">
    {{-- ── Item Info ── --}}
    <div class="col-md-7">
      <div class="ipb-card p-4 mb-4">
        <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--ipb-slate); margin-bottom:14px;">Barang</div>
        <div class="d-flex gap-3">
          <div style="width:72px; height:72px; border-radius:14px; overflow:hidden; flex-shrink:0;">
            <img src="{{ $rental->item->first_foto_url }}" style="width:100%;height:100%;object-fit:cover;" alt=""
                 onerror="this.onerror=null; this.parentElement.style.background='var(--ipb-slate)'">
          </div>
          <div>
            <h6 style="font-weight:700; color:var(--ipb-navy); margin-bottom:4px;">{{ $rental->item->nama }}</h6>
            <div style="font-size:13px; color:#7a8fa0;">{{ ucfirst($rental->item->kategori) }}</div>
            <a href="{{ route('items.show', $rental->item) }}" style="font-size:12px; color:var(--ipb-slate);">Lihat Item</a>
          </div>
        </div>
      </div>

      <div class="ipb-card p-4 mb-4">
        <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--ipb-slate); margin-bottom:14px;">Rincian</div>
        <div class="d-flex flex-column gap-2">
          <div class="d-flex justify-content-between"><span style="font-size:13px; color:#7a8fa0;">Tanggal Mulai</span><span style="font-size:13px; font-weight:600; color:var(--ipb-navy);">{{ \Carbon\Carbon::parse($rental->tanggal_mulai)->format('d M Y') }}</span></div>
          <div class="d-flex justify-content-between"><span style="font-size:13px; color:#7a8fa0;">Tanggal Selesai</span><span style="font-size:13px; font-weight:600; color:var(--ipb-navy);">{{ \Carbon\Carbon::parse($rental->tanggal_selesai)->format('d M Y') }}</span></div>
          <div class="d-flex justify-content-between"><span style="font-size:13px; color:#7a8fa0;">Durasi</span><span style="font-size:13px; font-weight:600; color:var(--ipb-navy);">{{ $rental->durasi_hari }} hari</span></div>
          <hr style="border-color:rgba(46,65,86,0.08); margin:4px 0;">
          <div class="d-flex justify-content-between"><span style="font-size:13px; color:#7a8fa0;">Harga sewa</span><span style="font-size:13px; font-weight:600; color:var(--ipb-navy);">Rp {{ number_format($rental->item->harga_per_hari * $rental->durasi_hari, 0, ',', '.') }}</span></div>
          @if($rental->item->deposit > 0)
          <div class="d-flex justify-content-between"><span style="font-size:13px; color:#7a8fa0;">Deposit</span><span style="font-size:13px; font-weight:600; color:var(--ipb-navy);">Rp {{ number_format($rental->item->deposit, 0, ',', '.') }}</span></div>
          @endif
          <div class="d-flex justify-content-between"><span style="font-size:14px; font-weight:700; color:var(--ipb-navy);">Total</span><span style="font-size:16px; font-weight:800; color:var(--ipb-navy);">Rp {{ number_format($rental->total_harga, 0, ',', '.') }}</span></div>
        </div>
      </div>

      @if($rental->catatan)
      <div class="ipb-card p-4 mb-4">
        <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--ipb-slate); margin-bottom:10px;">Catatan Penyewa</div>
        <p style="font-size:14px; color:#7a8fa0; margin:0; line-height:1.7;">{{ $rental->catatan }}</p>
      </div>
      @endif

      @if($rental->bukti_dp)
      <div class="ipb-card p-4 mb-4">
        <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--ipb-slate); margin-bottom:10px;">Bukti DP</div>
        <img src="{{ Storage::url($rental->bukti_dp) }}" style="width:100%; border-radius:12px;" alt="Bukti DP">
      </div>
      @endif

      @if($rental->status === 'finished' && $rental->rating)
      <div class="ipb-card p-4 mb-4">
        <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--ipb-slate); margin-bottom:10px;">Rating</div>
        <div class="d-flex gap-1 mb-2">
          @for($i=1; $i<=5; $i++)
          <i class="mdi mdi-star{{ $i <= $rental->rating ? '' : '-outline' }}" style="color:var(--ipb-gold); font-size:20px;"></i>
          @endfor
        </div>
        @if($rental->ulasan)
        <p style="font-size:14px; color:#7a8fa0; margin:0; line-height:1.7;">{{ $rental->ulasan }}</p>
        @endif
      </div>
      @endif
    </div>

    {{-- ── Right: Parties + Actions ── --}}
    <div class="col-md-5">
      <div class="ipb-card p-4 mb-4">
        <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--ipb-slate); margin-bottom:14px;">Penyewa</div>
        <div class="d-flex align-items-center gap-3">
          <img src="{{ $rental->penyewa->avatarUrl }}" style="width:42px; height:42px; border-radius:12px; object-fit:cover;" alt="">
          <div>
            <div style="font-weight:700; color:var(--ipb-navy); font-size:14px;">{{ $rental->penyewa->name }}</div>
            @if($rental->penyewa->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$rental->penyewa->whatsapp) }}" target="_blank" style="font-size:12px; color:var(--ipb-green); text-decoration:none;"><i class="mdi mdi-whatsapp"></i> {{ $rental->penyewa->whatsapp }}</a>
            @endif
          </div>
        </div>
      </div>

      <div class="ipb-card p-4 mb-4">
        <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--ipb-slate); margin-bottom:14px;">Pemilik</div>
        <div class="d-flex align-items-center gap-3">
          <img src="{{ $rental->pemilik->avatarUrl }}" style="width:42px; height:42px; border-radius:12px; object-fit:cover;" alt="">
          <div>
            <div style="font-weight:700; color:var(--ipb-navy); font-size:14px;">{{ $rental->pemilik->name }}</div>
            @if($rental->pemilik->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$rental->pemilik->whatsapp) }}" target="_blank" style="font-size:12px; color:var(--ipb-green); text-decoration:none;"><i class="mdi mdi-whatsapp"></i> {{ $rental->pemilik->whatsapp }}</a>
            @endif
          </div>
        </div>
      </div>

      {{-- ── Actions ── --}}
      @php $isPemilik = auth()->id() === $rental->pemilik_id; $isPenyewa = auth()->id() === $rental->penyewa_id; @endphp
      <div class="ipb-card p-4">
        <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--ipb-slate); margin-bottom:14px;">Aksi</div>

        {{-- PEMILIK ACTIONS --}}
        @if($isPemilik)
          @if($rental->status === 'pending')
          <form method="POST" action="{{ route('rentals.action', $rental) }}" class="mb-2">
            @csrf <input type="hidden" name="action" value="accept">
            <button type="submit" class="btn btn-navy w-100 py-2" style="border-radius:10px; font-weight:700;">
              <i class="mdi mdi-check me-1"></i> Terima Permintaan
            </button>
          </form>
          <form method="POST" action="{{ route('rentals.action', $rental) }}">
            @csrf <input type="hidden" name="action" value="reject">
            <button type="submit" class="btn w-100 py-2" style="border-radius:10px; font-weight:700; background:rgba(192,118,106,0.12); color:#8a3a30; border:1px solid rgba(192,118,106,0.25);"
              onclick="return confirm('Tolak permintaan sewa ini?')">
              <i class="mdi mdi-close me-1"></i> Tolak
            </button>
          </form>
          @endif

          @if($rental->status === 'active')
          <form method="POST" action="{{ route('rentals.action', $rental) }}">
            @csrf <input type="hidden" name="action" value="finish">
            <button type="submit" class="btn btn-navy w-100 py-2" style="border-radius:10px; font-weight:700;">
              <i class="mdi mdi-flag-checkered me-1"></i> Tandai Selesai
            </button>
          </form>
          @endif
        @endif

        {{-- PENYEWA ACTIONS --}}
        @if($isPenyewa)
          @if($rental->status === 'pending')
          <form method="POST" action="{{ route('rentals.action', $rental) }}">
            @csrf <input type="hidden" name="action" value="cancel">
            <button type="submit" class="btn w-100 py-2" style="border-radius:10px; font-weight:700; background:rgba(192,118,106,0.12); color:#8a3a30; border:1px solid rgba(192,118,106,0.25);"
              onclick="return confirm('Batalkan permintaan ini?')">
              <i class="mdi mdi-cancel me-1"></i> Batalkan
            </button>
          </form>
          @endif

          @if($rental->status === 'dp_paid')
          <form method="POST" action="{{ route('rentals.action', $rental) }}" enctype="multipart/form-data">
            @csrf <input type="hidden" name="action" value="confirm_dp">
            <div class="mb-3">
              <label class="form-label-ipb">Upload Bukti DP</label>
              <input type="file" name="bukti_dp" class="form-control form-control-ipb" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-navy w-100 py-2" style="border-radius:10px; font-weight:700;">
              <i class="mdi mdi-upload me-1"></i> Kirim Bukti DP
            </button>
          </form>
          @endif

          @if($rental->status === 'finished' && !$rental->rating)
          <form method="POST" action="{{ route('rentals.action', $rental) }}">
            @csrf <input type="hidden" name="action" value="rate">
            <div class="mb-3">
              <label class="form-label-ipb">Rating</label>
              <div class="d-flex gap-2" id="starRow">
                @for($i=1;$i<=5;$i++)
                <i class="mdi mdi-star-outline" data-val="{{ $i }}" style="font-size:28px; color:rgba(46,65,86,0.2); cursor:pointer;" onclick="setRating({{ $i }})"></i>
                @endfor
              </div>
              <input type="hidden" name="rating" id="ratingInput">
            </div>
            <div class="mb-3">
              <label class="form-label-ipb">Ulasan (opsional)</label>
              <textarea name="ulasan" class="form-control form-control-ipb" rows="2" placeholder="Bagikan pengalamanmu..."></textarea>
            </div>
            <button type="submit" class="btn btn-navy w-100 py-2" style="border-radius:10px; font-weight:700;">
              <i class="mdi mdi-star me-1"></i> Kirim Rating
            </button>
          </form>
          @endif
        @endif

        @if(in_array($rental->status, ['active','dp_paid','finished']))
        <a href="{{ route('chat.index', ['with' => $isPemilik ? $rental->penyewa_id : $rental->pemilik_id]) }}" class="btn btn-outline-navy w-100 py-2 mt-2" style="border-radius:10px; font-weight:600;">
          <i class="mdi mdi-chat-outline me-1"></i> Chat
        </a>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function setRating(val) {
  document.getElementById('ratingInput').value = val;
  document.querySelectorAll('#starRow .mdi').forEach((el, i) => {
    el.className = i < val ? 'mdi mdi-star' : 'mdi mdi-star-outline';
    el.style.color = i < val ? 'var(--ipb-gold)' : 'rgba(46,65,86,0.2)';
  });
}
</script>
@endpush
