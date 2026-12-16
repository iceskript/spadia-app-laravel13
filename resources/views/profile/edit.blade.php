<x-app-layout headerTitle="Profil Saya">
    <div class="mx-auto max-w-3xl space-y-5">
        <div class="border-b border-slate-200 pb-5">
            <p class="text-sm font-medium text-slate-600">Pengaturan akun</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight text-slate-950">Profil Saya</h2>
            <p class="mt-1 text-sm text-slate-600">Kelola informasi akun dan keamanan akses Anda.</p>
        </div>
        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            @include('profile.partials.update-profile-information-form')
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            @include('profile.partials.update-password-form')
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>
