@if (setting('contact.whatsapp_floating', true) && ($wa = \App\Support\Links::whatsapp()))
    {{-- Tombol WhatsApp mengambang (bisa dimatikan di Pengaturan Situs). Di ponsel hanya ikon agar tidak menutupi konten. --}}
    <a href="{{ $wa }}" target="_blank" rel="noopener" aria-label="{{ __('Chat WhatsApp dengan Impresia') }}"
        class="fixed right-4 z-30 inline-flex size-14 items-center justify-center gap-2 rounded-full bg-brand-blue text-white shadow-[0_8px_24px_rgb(0_0_0/0.25)] transition-colors hover:bg-brand-blue-dark active:bg-ink sm:w-auto sm:px-5"
        style="bottom: max(1rem, env(safe-area-inset-bottom))">
        <x-glyph name="whatsapp" class="size-6" />
        <span class="hidden font-semibold sm:inline">WhatsApp</span>
    </a>
@endif
