@extends('layouts.app')

@section('title','Studio ya Mialiko | A5 Premium PDF')

@section('content')
<!-- External Resources -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com">
<script src="https://cdnjs.cloudflare.com"></script>
<script src="https://cdnjs.cloudflare.com"></script>

<style>
    @import url('https://fonts.googleapis.com');

    .font-premium { font-family: 'Cinzel', serif; }
    .font-main { font-family: 'Montserrat', sans-serif; }

    .a5-container {
        width: 560px;
        height: 795px;
        background: #000;
        position: relative;
        color: white;
        overflow: hidden;
        margin: 0 auto;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .gold-gradient {
        background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fcf6ba, #aa771c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .glass-footer {
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(25px);
        border-top: 1px solid rgba(191, 149, 63, 0.5);
        padding: 1rem 1.2rem;
    }

    /* Further Reduced Font Size for Guest Name */
    .guest-name-wrap {
        font-size: clamp(1rem, 3.5vw, 1.6rem);
        line-height: 1.2;
        word-wrap: break-word;
        display: block;
        width: 100%;
        letter-spacing: 0.05em;
    }

    .badge-single { background: linear-gradient(135deg, #43cea2, #185a9d); }
    .badge-double { background: linear-gradient(135deg, #ff7e5f, #feb47b); }
</style>

<div class="max-w-7xl mx-auto p-6">
    <!-- Search Bar -->
    <form action="{{ route('guests.search') }}" method="GET" class="no-print mb-8 bg-white p-4 rounded-2xl shadow-xl flex flex-col md:flex-row items-center gap-4">
        <div class="relative flex-grow w-full">
            <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Andika jina la mgeni..." class="w-full pl-12 pr-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition">Tafuta</button>
            <button type="button" onclick="exportAll()" class="px-6 py-3 bg-black text-white font-bold rounded-xl flex items-center gap-2">
                <i class="fas fa-file-export text-yellow-500"></i> Pakua Zote
            </button>
        </div>
    </form>

    <div id="cardsContainer" class="grid grid-cols-1 xl:grid-cols-2 gap-16">
        @foreach($guests as $guest)
        @php
            $event = $guest->event;
            $qrToken = $guest->qr_code ?? $guest->qr_token;
            $coverImage = $event->cover_image ? asset('storage/' . $event->cover_image) : asset('storage/event_covers/background.jpg');
            $karibisha = (strtolower($guest->invitation_type) === 'single') ? 'kukukaribisha' : 'kuwakaribisha';
        @endphp

        <div class="relative group">
            <div class="no-print absolute -right-4 top-0 flex flex-col gap-2 z-50">
                <button onclick="exportA5('card-{{ $guest->id }}', '{{ $guest->name }}', 'png')" class="bg-blue-600 text-white p-3 rounded-lg shadow-lg hover:scale-110 transition">
                    <i class="fas fa-image"></i>
                </button>
                <button onclick="exportA5('card-{{ $guest->id }}', '{{ $guest->name }}', 'pdf')" class="bg-red-600 text-white p-3 rounded-lg shadow-lg hover:scale-110 transition">
                    <i class="fas fa-file-pdf"></i>
                </button>
            </div>

            <div id="card-{{ $guest->id }}" class="a5-container flex flex-col shadow-2xl">
                <img src="{{ $coverImage }}" class="absolute inset-0 w-full h-full object-cover opacity-100">
                <div class="absolute inset-0 bg-gradient-to-b from-black/90 via-black/30 to-black"></div>

                <div class="relative z-10 flex flex-col h-full">
                    <div class="pt-10 text-center px-10">
                        <h1 class="text-3xl font-premium gold-gradient uppercase leading-tight mb-2">{{ $event->title }}</h1>
                        {{-- Add underLines --}}
                        <div class="w-full h-1 bg-yellow-500 mb-4"></div>
                        <div class="px-4">
                            <p class="text-[20px] font-main text-white italic leading-relaxed font-medium">
                                "{{ $event->description }}"
                            </p>
                        </div>
                    </div>

                    <div class="flex-grow flex flex-col justify-center px-10 text-center">
                        <div class="py-8 border-y border-white/20 backdrop-blur-lg bg-whitesmoke/40 relative px-4">
                            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                                <span class="{{ strtolower($guest->invitation_type) === 'single' ? 'badge-single' : 'badge-double' }} px-5 py-0.5 rounded-full text-[9px] uppercase font-bold tracking-[0.2em]">
                                    {{ $guest->invitation_type }}
                                </span>
                            </div>
                            <p class="text-[11px] uppercase tracking-[0.3em] text-gray-300 mb-3 font-semibold italic">Tunayo Furaha {{ $karibisha }}</p>

                            <h3 class="font-premium text-white font-bold uppercase guest-name-wrap">
                                {{ $guest->name }}
                            </h3>

                            <p class="text-[10px] mt-6 uppercase tracking-[0.4em] text-yellow-500 italic font-bold">Kwenye sherehe ya {{ $event->occasion }} ya</p>
                            <h2 class="text-2xl font-premium mt-1 text-white uppercase tracking-widest leading-none">{{ $event->event_owner }}</h2>
                        </div>
                    </div>

                    <div class="glass-footer">
                        <div class="grid grid-cols-12 gap-4 items-center">
                            <div class="col-span-8">
                                <div class="grid grid-cols-2 gap-4 mb-3">
                                    <div>
                                        <p class="text-[8px] uppercase text-yellow-500 font-bold mb-1 tracking-widest">Tarehe</p>
                                        <p class="text-xs font-main font-bold">{{ \Carbon\Carbon::parse($event->event_date)->format('d . m . Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[8px] uppercase text-yellow-500 font-bold mb-1 tracking-widest">Mahali</p>
                                        <p class="text-xs font-main font-bold whitespace-normal leading-tight">{{ $event->location }}</p>
                                    </div>
                                </div>
                               <div class="pt-3 mt-1 border-t border-white/30 space-y-2.5">
    @foreach($event->contacts->take(3) as $contact)
    <div class="flex items-center justify-between gap-2">
        <!-- Left Side: Name and Role Badge -->
        <div class="flex items-center gap-2 min-w-0">
            <span class="text-[10px] font-black uppercase text-white tracking-tight truncate">
                {{ $contact->name }}
            </span>
            <span class="text-[7px] px-1.5 py-0.5 bg-white text-black font-bold uppercase rounded-sm leading-none">
                {{ $contact->person_role }}
            </span>
        </div>

        <!-- Right Side: Account Type and Phone -->
        <div class="flex items-center gap-2 shrink-0">
            @if($contact->account_type)
                <span class="text-yellow-400 text-[8px] font-black italic uppercase tracking-tighter">
                    {{ $contact->account_type }}
                </span>
            @endif

            <!-- Phone/Account No: Increased opacity for visibility -->
            <span class="text-white/90 font-mono text-[9px] font-bold bg-black/40 px-1 rounded">
                {{ $contact->phone }}
            </span>
        </div>
    </div>
    @endforeach
</div>


                            </div>
                            <div class="col-span-4 flex flex-col items-center">
                                <div class="p-1.5 bg-white rounded shadow-2xl">
                                    {!! QrCode::size(75)->generate($qrToken) !!}
                                </div>
                                <p class="text-[7px] mt-2 opacity-50 uppercase tracking-widest font-bold">Scan to Verify</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
    function exportA5(cardId, guestName, format) {
        const card = document.getElementById
                    </div>

                    <div class="flex-grow flex flex-col justify-center px-10 text-center">
                        <div class="py-8 border-y border-white/20 backdrop-blur-lg bg-whitesmoke/40 relative px-4">
                            <div class(cardId);
        html2canvas(card, { scale: 3, useCORS: true }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            if (format === 'png') {
                const link = document.createElement('a');
                link.download = `Mwaliko_${guestName.replace(/\s+/g, '_')}.png`;
                link.href = imgData;
                link.click();
            } else {
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF('p', 'mm', 'a5');
                pdf.addImage(imgData, 'PNG', 0, 0, 148, 210);
                pdf.save(`Mwaliko_${guestName.replace(/\s+/g, '_')}.pdf`);
            }
        });
    }

    async function exportAll() {
        const cards = document.querySelectorAll('[id^="card-"]');
        for (let card of cards) {
            const name = card.querySelector('h3').innerText;
            exportA5(card.id, name, 'png');
            await new Promise(r => setTimeout(r, 1500));
        }
    }
</script>
@endsection
