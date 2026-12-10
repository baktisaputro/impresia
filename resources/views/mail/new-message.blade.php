<x-mail::message>
# Pesan baru dari formulir kontak

**Nama:** {{ $message->name }}
@if ($message->company)
**Instansi/perusahaan:** {{ $message->company }}
@endif
**Email:** {{ $message->email }}
@if ($message->phone)
**WhatsApp:** {{ $message->phone }}
@endif
@if ($message->service)
**Layanan:** {{ $message->service }}
@endif
@if ($message->budget)
**Perkiraan anggaran:** {{ $message->budget }}
@endif

{{ $message->body }}

<x-mail::button :url="url('/admin/messages/'.$message->id)">
Buka di panel admin
</x-mail::button>

Balas email ini untuk langsung membalas pengirim.
</x-mail::message>
