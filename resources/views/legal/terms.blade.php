{{-- Terms of use for the demo. --}}
@php $repo = config('app.repo_url'); @endphp

<x-layouts.app :title="__('Terms of use')" :description="__('The rules for using this demo.')">
    <x-ticket :title="__('Terms of use')" form-no="0091" :date="\Illuminate\Support\Carbon::parse('2026-12-25')" class="legal-ticket">
        <x-slot:stub>
            <p class="stub-lead">{{ __('The rules for using this demo.') }}</p>
            <p class="stub-switch mb-0"><a href="{{ route('legal.privacy') }}">{{ __('Privacy') }}</a></p>
        </x-slot:stub>

        <div class="legal">
            @if (app()->getLocale() === 'tr')
                <p class="legal-lead">crowdpleaser, bir geliştiricinin yeteneklerini göstermek için yaptığı bir portfolyo projesidir. Ticari bir işletme değildir. Hesap açarken aşağıdaki koşulları kabul edersin.</p>

                <h2>Bu bir demodur</h2>
                <ul>
                    <li>Etkinlikler, mekânlar ve fiyatlar uydurmadır; gerçek etkinlik ya da mekânlarla benzerlik tesadüftür, hiçbiriyle bağlantımız yoktur. Şehir ve semt adları gerçektir. Alınan biletler hiçbir etkinliğe giriş hakkı vermez.</li>
                    <li>Ödeme adımı bir benzetimdir: kart bilgisi istenmez, para çekilmez.</li>
                    <li>Hesaplar, siparişler ve etkinlikler önceden haber verilmeden silinebilir.</li>
                </ul>

                <h2>Fiyat, iptal ve iade</h2>
                <ul>
                    <li>Gördüğün bilet fiyatı son fiyattır; hizmet bedeli ya da sonradan eklenen bir ücret yoktur.</li>
                    <li>Ödenmemiş siparişi sipariş sayfasından iptal edebilirsin. Ödenmezse 15 dakika sonra kendiliğinden iptal olur.</li>
                    <li>Gerçek para alınmadığı için iade edilecek bir tutar da yoktur. Ödenmiş demo siparişleri siteden iptal edilemez.</li>
                </ul>

                <h2>Kullanım kuralları</h2>
                <ul>
                    <li>Hesap açmak için 18 yaşında ya da daha büyük olmalısın.</li>
                    <li>Başkasının hesabına girmeye çalışma ve başkasının kişisel bilgilerini girme.</li>
                    <li>Siteye otomatik istek yağdırma; formlar ve API istek sınırıyla korunur.</li>
                    <li>Bir güvenlik açığı bulursan kötüye kullanmak yerine <a href="{{ $repo }}/issues">GitHub üzerinden</a> bildir.</li>
                    <li>Hakaret, yasa dışı ya da başkalarının haklarını çiğneyen içerik ekleme.</li>
                </ul>

                <h2>Sorumluluk</h2>
                <p>Site "olduğu gibi" sunulur. Kesintisiz ya da hatasız çalışacağı garanti edilmez ve kullanımından doğan sonuçlardan sorumluluk kabul edilmez.</p>

                <h2>Kaynak kodu</h2>
                <p>Sitenin kaynak kodu <a href="{{ $repo }}">GitHub'da</a> açıktır. Soru ve önerilerini oradan iletebilirsin. Kullandığımız yazı tipi ve açık kaynak kütüphanelerin lisansları <a href="{{ asset('licenses.txt') }}">burada</a>.</p>
            @else
                <p class="legal-lead">crowdpleaser is a portfolio project built to show a developer's skills. It is not a business. You accept the terms below when you open an account.</p>

                <h2>This is a demo</h2>
                <ul>
                    <li>The events, venues and prices are invented; any likeness to real events or venues is a coincidence and we have no connection with them. City and district names are real. Tickets bought here give no entry to any event.</li>
                    <li>The payment step is a simulation: no card details are asked for and no money is taken.</li>
                    <li>Accounts, orders and events may be deleted without notice.</li>
                </ul>

                <h2>Prices, cancellations and refunds</h2>
                <ul>
                    <li>The ticket price you see is the final price; there is no service fee and nothing is added later.</li>
                    <li>You can cancel an unpaid order on its page. If it is not paid, it is cancelled by itself after 15 minutes.</li>
                    <li>No real money is taken, so there is nothing to refund. Paid demo orders cannot be cancelled on the site.</li>
                </ul>

                <h2>Rules of use</h2>
                <ul>
                    <li>You must be 18 or older to open an account.</li>
                    <li>Don't try to get into other people's accounts, and don't enter other people's personal details.</li>
                    <li>Don't flood the site with automated requests; forms and the API are rate limited.</li>
                    <li>If you find a security hole, report it <a href="{{ $repo }}/issues">on GitHub</a> instead of using it.</li>
                    <li>Don't add abusive, illegal or rights-infringing content.</li>
                </ul>

                <h2>Liability</h2>
                <p>The site is provided "as is". It is not guaranteed to run without interruption or errors, and no liability is accepted for the consequences of using it.</p>

                <h2>Source code</h2>
                <p>The site's source code is open <a href="{{ $repo }}">on GitHub</a>. Send questions and suggestions there. The licences of the font and open source libraries we use are <a href="{{ asset('licenses.txt') }}">here</a>.</p>
            @endif
        </div>
    </x-ticket>
</x-layouts.app>
