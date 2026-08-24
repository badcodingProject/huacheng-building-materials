@extends('layouts.website', ['title' => 'Kontak - Huacheng Building Materials'])

@section('content')
<section class="bg-hc-light">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <p class="text-sm font-bold uppercase tracking-[0.22em] text-hc-primary">Kontak / 联系方式</p>
        <h1 class="mt-4 text-4xl font-bold tracking-tight text-hc-text sm:text-5xl">Hubungi Huacheng</h1>
        <p class="mt-5 max-w-2xl text-hc-softText">
            Untuk permintaan penawaran, katalog produk, dan konsultasi proyek.<br>
            如需产品咨询、报价或项目合作，请联系我们。
        </p>
    </div>
</section>

<section class="py-16">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
        
        <!-- BARIS 1: GENERAL MANAGER -->
        <div class="rounded-3xl border border-hc-line bg-white p-8 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-hc-primary">General Manager</p>
            <h2 class="mt-3 text-2xl font-bold text-hc-text">Chen Xiao Li / 陈萧丽</h2>
            <p class="mt-3 text-hc-softText">Indonesia Huacheng Building Materials Co., Ltd</p>
        </div>

        <!-- BARIS 1: PHONE -->
        <div class="rounded-3xl border border-hc-line bg-white p-8 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-hc-primary">Phone</p>
            <h2 class="mt-3 text-2xl font-bold text-hc-text">135 7551 4666</h2>
            <p class="mt-3 text-hc-softText">Telepon perusahaan / 公司电话</p>
        </div>

        <!-- BARIS 1: WHATSAPP ADMIN (DENGAN SILUET WA) -->
        <div class="relative overflow-hidden rounded-3xl border border-hc-line bg-white p-8 shadow-sm">
            <!-- Siluet Logo WhatsApp -->
            <svg class="pointer-events-none absolute -bottom-8 -right-8 h-44 w-44 text-hc-primary/15" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984 0 1.762.459 3.48 1.332 5.001L2 22l5.129-1.341c1.472.802 3.134 1.225 4.88 1.225h.005c5.506 0 9.99-4.478 9.99-9.985 0-2.668-1.039-5.176-2.926-7.062A9.924 9.924 0 0 0 12.012 2zm.005 18.232h-.004a8.293 8.293 0 0 1-4.226-1.157l-.303-.18-3.141.822.837-3.057-.197-.314a8.27 8.27 0 0 1-1.27-4.362c0-4.57 3.719-8.289 8.29-8.289 2.215 0 4.296.863 5.861 2.43 1.566 1.567 2.427 3.65 2.427 5.864 0 4.571-3.719 8.29-8.284 8.29zm4.544-6.206c-.249-.125-1.475-.728-1.704-.812-.229-.083-.396-.125-.562.125-.166.249-.645.812-.791.978-.146.166-.292.187-.541.062s-1.054-.389-2.008-1.24c-.742-.662-1.243-1.48-1.389-1.73-.146-.249-.016-.384.109-.508.113-.112.249-.292.374-.437.125-.146.166-.249.249-.416.083-.166.042-.312-.021-.437-.062-.125-.562-1.352-.77-1.851-.203-.487-.41-.421-.562-.428l-.479-.008c-.166 0-.437.062-.665.312s-.873.853-.873 2.08.894 2.413 1.019 2.579c.125.166 1.76 2.688 4.264 3.768.596.257 1.061.411 1.424.526.598.19 1.142.163 1.572.099.48-.071 1.475-.603 1.683-1.185.208-.582.208-1.081.146-1.185-.063-.104-.229-.166-.479-.291z"/>
            </svg>

            <div class="relative z-10">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-hc-primary">WhatsApp (General Admin)</p>
                <h2 class="mt-3 text-2xl font-bold text-hc-text">+62 821-1660-7988</h2>
                <p class="mt-3 text-hc-softText">General Admin / 综合行政</p>
                <a href="https://wa.me/6282116607988?text={{ urlencode('Halo, apakah boleh menanyakan soal produk-produknya?') }}" class="mt-5 inline-flex rounded-full bg-hc-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-hc-primaryDark">
                    Chat WhatsApp
                </a>
            </div>
        </div>

        <!-- BARIS 2: ERICK (PROFILE CARD) -->
        <div class="rounded-3xl border border-hc-line bg-white p-8 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-hc-primary">Admin Marketing / 市场行政</p>
            <h2 class="mt-3 text-2xl font-bold text-hc-text">Erick</h2>
            <p class="mt-3 text-hc-softText">
                Admin Marketing of PT Huacheng Building Materials Indonesia<br>
                印尼华诚建材有限公司 市场行政
            </p>
        </div>

        <!-- BARIS 2: WHATSAPP ERICK (SPAN 2 + SILUET WA) -->
        <div class="relative overflow-hidden rounded-3xl border border-hc-line bg-white p-8 shadow-sm lg:col-span-2">
            <!-- Siluet Logo WhatsApp -->
            <svg class="pointer-events-none absolute -bottom-10 -right-8 h-56 w-56 text-hc-primary/15" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984 0 1.762.459 3.48 1.332 5.001L2 22l5.129-1.341c1.472.802 3.134 1.225 4.88 1.225h.005c5.506 0 9.99-4.478 9.99-9.985 0-2.668-1.039-5.176-2.926-7.062A9.924 9.924 0 0 0 12.012 2zm.005 18.232h-.004a8.293 8.293 0 0 1-4.226-1.157l-.303-.18-3.141.822.837-3.057-.197-.314a8.27 8.27 0 0 1-1.27-4.362c0-4.57 3.719-8.289 8.29-8.289 2.215 0 4.296.863 5.861 2.43 1.566 1.567 2.427 3.65 2.427 5.864 0 4.571-3.719 8.29-8.284 8.29zm4.544-6.206c-.249-.125-1.475-.728-1.704-.812-.229-.083-.396-.125-.562.125-.166.249-.645.812-.791.978-.146.166-.292.187-.541.062s-1.054-.389-2.008-1.24c-.742-.662-1.243-1.48-1.389-1.73-.146-.249-.016-.384.109-.508.113-.112.249-.292.374-.437.125-.146.166-.249.249-.416.083-.166.042-.312-.021-.437-.062-.125-.562-1.352-.77-1.851-.203-.487-.41-.421-.562-.428l-.479-.008c-.166 0-.437.062-.665.312s-.873.853-.873 2.08.894 2.413 1.019 2.579c.125.166 1.76 2.688 4.264 3.768.596.257 1.061.411 1.424.526.598.19 1.142.163 1.572.099.48-.071 1.475-.603 1.683-1.185.208-.582.208-1.081.146-1.185-.063-.104-.229-.166-.479-.291z"/>
            </svg>

            <div class="relative z-10">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-hc-primary">WhatsApp (Admin Marketing)</p>
                <h2 class="mt-3 text-2xl font-bold text-hc-text">+62 819-0288-5000</h2>
                <p class="mt-3 text-hc-softText">Admin Marketing / 市场行政</p>
                <a href="https://wa.me/6281902885000?text={{ urlencode('Halo Pak Erick, apakah boleh menanyakan soal produk-produknya?') }}" class="mt-5 inline-flex rounded-full bg-hc-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-hc-primaryDark">
                    Chat WhatsApp
                </a>
            </div>
        </div>

        <!-- BARIS 3: NOVEN (PROFILE CARD) -->
        <div class="rounded-3xl border border-hc-line bg-white p-8 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-hc-primary">Admin Modular / 模块化行政</p>
            <h2 class="mt-3 text-2xl font-bold text-hc-text">Noven</h2>
            <p class="mt-3 text-hc-softText">
                Admin Modular of PT Huacheng Building Materials Indonesia<br>
                印尼华诚建材有限公司 模块化行政
            </p>
        </div>

        <!-- BARIS 3: WHATSAPP NOVEN (SPAN 2 + SILUET WA) -->
        <div class="relative overflow-hidden rounded-3xl border border-hc-line bg-white p-8 shadow-sm lg:col-span-2">
            <!-- Siluet Logo WhatsApp -->
            <svg class="pointer-events-none absolute -bottom-10 -right-8 h-56 w-56 text-hc-primary/15" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984 0 1.762.459 3.48 1.332 5.001L2 22l5.129-1.341c1.472.802 3.134 1.225 4.88 1.225h.005c5.506 0 9.99-4.478 9.99-9.985 0-2.668-1.039-5.176-2.926-7.062A9.924 9.924 0 0 0 12.012 2zm.005 18.232h-.004a8.293 8.293 0 0 1-4.226-1.157l-.303-.18-3.141.822.837-3.057-.197-.314a8.27 8.27 0 0 1-1.27-4.362c0-4.57 3.719-8.289 8.29-8.289 2.215 0 4.296.863 5.861 2.43 1.566 1.567 2.427 3.65 2.427 5.864 0 4.571-3.719 8.29-8.284 8.29zm4.544-6.206c-.249-.125-1.475-.728-1.704-.812-.229-.083-.396-.125-.562.125-.166.249-.645.812-.791.978-.146.166-.292.187-.541.062s-1.054-.389-2.008-1.24c-.742-.662-1.243-1.48-1.389-1.73-.146-.249-.016-.384.109-.508.113-.112.249-.292.374-.437.125-.146.166-.249.249-.416.083-.166.042-.312-.021-.437-.062-.125-.562-1.352-.77-1.851-.203-.487-.41-.421-.562-.428l-.479-.008c-.166 0-.437.062-.665.312s-.873.853-.873 2.08.894 2.413 1.019 2.579c.125.166 1.76 2.688 4.264 3.768.596.257 1.061.411 1.424.526.598.19 1.142.163 1.572.099.48-.071 1.475-.603 1.683-1.185.208-.582.208-1.081.146-1.185-.063-.104-.229-.166-.479-.291z"/>
            </svg>

            <div class="relative z-10">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-hc-primary">WhatsApp (Admin Modular)</p>
                <h2 class="mt-3 text-2xl font-bold text-hc-text">+62 821-2127-7374</h2>
                <p class="mt-3 text-hc-softText">Admin Modular / 模块化行政</p>
                <a href="https://wa.me/6282121277374?text={{ urlencode('Halo Pak Noven, apakah boleh menanyakan soal produk-produknya?') }}" class="mt-5 inline-flex rounded-full bg-hc-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-hc-primaryDark">
                    Chat WhatsApp
                </a>
            </div>
        </div>

    </div>
</section>

<section class="bg-hc-bg py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-[2rem] border border-hc-line bg-white p-8 sm:p-10 lg:p-12">
            <p class="text-sm font-bold uppercase tracking-[0.22em] text-hc-primary">Business Scope / 经营范围</p>
            <h2 class="mt-4 text-3xl font-bold text-hc-text">Ruang Lingkup Produk</h2>
            <p class="mt-5 max-w-4xl leading-8 text-hc-softText">
                Clean board, aksesoris, ubin baja warna, ubin resin, ubin PVC, rumah panel portabel, dan rumah kontainer bongkar pasang cepat.<br>
                洁净板、配件、彩钢瓦、树脂瓦、PVC瓦、活动板房、快拼箱房。
            </p>
        </div>
    </div>
</section>
@endsection
