{{-- Privacy: what this demo actually stores (keep in step with the code: cookies, tables, hosting). --}}
@php $repo = config('app.repo_url'); @endphp

<x-layouts.app :title="__('Privacy')" :description="__('What this demo stores about you, and why.')">
    <x-ticket :title="__('Privacy')" form-no="0090" :date="\Illuminate\Support\Carbon::parse('2026-12-25')" class="legal-ticket">
        <x-slot:stub>
            <p class="stub-lead">{{ __('What this demo stores about you, and why.') }}</p>
            <p class="stub-switch mb-0"><a href="{{ route('legal.terms') }}">{{ __('Terms of use') }}</a></p>
        </x-slot:stub>

        <div class="legal">
            @if (app()->getLocale() === 'tr')
                <p class="legal-lead">crowdpleaser bir portfolyo projesidir. Etkinlikler uydurmadır, gerçek bilet satılmaz ve ödeme alınmaz. Lütfen gerçek kişisel bilgilerini girme; giriş sayfasındaki demo hesaplarını kullanabilirsin.</p>

                <h2>Ne saklıyoruz?</h2>
                <ul>
                    <li><strong>Hesap:</strong> ad soyad, e-posta ve şifre. Şifre geri çevrilemeyen bir özet (hash) olarak saklanır; kimse düz halini göremez.</li>
                    <li><strong>Siparişler ve biletler:</strong> hangi etkinlikten kaç bilet aldığın, bilet kodların ve kapıda okutulma saatin.</li>
                    <li><strong>Etkinlikler:</strong> organizatörsen oluşturduğun etkinlikler ve bilet türleri.</li>
                    <li><strong>Güvenlik kayıtları:</strong> giriş, çıkış ve hatalı giriş denemeleri ile rol değiştirme, etkinlik iptali gibi önemli işlemlerin zamanı. IP adresin bu kayıtlara yazılmaz; kayıtlar 90 gün sonra silinir.</li>
                </ul>

                <h2>Neden?</h2>
                <p>Yalnızca siteyi çalıştırmak için: hesabını açmak, biletlerini göstermek ve kapıda bileti kontrol etmek. Verilerin reklam, profil çıkarma ya da satış için kullanılmaz.</p>

                <h2>Kim görür?</h2>
                <p>Kendi siparişlerini ve biletlerini sen görürsün. Bir etkinliğin organizatörü o etkinliğin satış sayılarını ve kapıda okutulan bilet kodlarını görür. Yönetici hesapları kullanıcı listesini ve rolleri yönetir; demo yönetici hesabı herkese açık olduğu için gerçekten kayıt olanların adı ve e-postası orada maskelenir. Verilerin üçüncü taraflarla paylaşılmaz.</p>

                <h2>Çerezler</h2>
                <p>Yalnızca sitenin çalışması için zorunlu çerezler kullanılır, bu yüzden çerez onay penceresi yoktur:</p>
                <ul>
                    <li><code>crowdpleaser-session</code>: oturumunu ve dil seçimini tutar; 2 saat işlem yapılmazsa sona erer.</li>
                    <li><code>XSRF-TOKEN</code>: formları başka sitelerin sahte isteklerine karşı korur.</li>
                    <li><code>remember_web_…</code>: yalnızca girişte oturumunun açık kalmasını seçersen konur.</li>
                </ul>
                <p>Analiz, reklam ya da takip aracı (Google Analytics, Meta Pixel gibi) yoktur.</p>

                <h2>Nerede saklanır?</h2>
                <p>Site ve veritabanı Render'ın Frankfurt (Almanya) sunucularında çalışır. Demo veritabanı zaman zaman sıfırlanabilir; bu durumda hesaplar ve siparişler silinir.</p>

                <h2>Haklarım ve iletişim</h2>
                <p>Hesabını istediğin an <a href="{{ route('account.show') }}">hesap sayfandan</a> silebilirsin: adın ve e-postan silinir, geçmiş satışlar yalnızca isimsiz olarak toplamlarda kalır. Bir sorun görürsen <a href="{{ $repo }}/issues">GitHub üzerinden</a> bildirebilirsin; oraya kişisel bilgi yazma.</p>
            @else
                <p class="legal-lead">crowdpleaser is a portfolio project. The events are invented, no real tickets are sold and no payment is taken. Please don't enter real personal details; you can use the demo accounts on the sign-in page.</p>

                <h2>What we store</h2>
                <ul>
                    <li><strong>Account:</strong> your name, email and password. The password is kept as a one-way hash; nobody can see it in plain text.</li>
                    <li><strong>Orders and tickets:</strong> how many tickets you bought for which event, your ticket codes and when they were scanned at the door.</li>
                    <li><strong>Events:</strong> if you are an organizer, the events and ticket types you create.</li>
                    <li><strong>Security records:</strong> when you signed in or out, failed sign-ins, and important actions such as role changes or cancelling an event. Your IP address is not part of these records; they are deleted after 90 days.</li>
                </ul>

                <h2>Why</h2>
                <p>Only to run the site: to open your account, show your tickets and check them at the door. Your data is not used for advertising, profiling or sale.</p>

                <h2>Who sees it</h2>
                <p>You see your own orders and tickets. An event's organizer sees that event's sales figures and the ticket codes scanned at its door. Admin accounts manage the user list and roles; because the demo admin account is open to everyone, the name and email of anyone who really signed up are masked there. Your data is not shared with third parties.</p>

                <h2>Cookies</h2>
                <p>Only cookies the site needs to work are used, which is why there is no cookie consent banner:</p>
                <ul>
                    <li><code>crowdpleaser-session</code>: keeps you signed in and remembers your language; it expires after 2 hours without activity.</li>
                    <li><code>XSRF-TOKEN</code>: protects forms against forged requests from other sites.</li>
                    <li><code>remember_web_…</code>: set only if you tick "Keep me signed in" when signing in.</li>
                </ul>
                <p>There are no analytics, advertising or tracking tools (such as Google Analytics or Meta Pixel).</p>

                <h2>Where it is stored</h2>
                <p>The site and its database run on Render's servers in Frankfurt, Germany. The demo database may be reset from time to time, which deletes accounts and orders.</p>

                <h2>Your rights and contact</h2>
                <p>You can delete your account at any time on <a href="{{ route('account.show') }}">your account page</a>: your name and email are erased, and past sales stay in the totals without a name. To report a problem, open an issue <a href="{{ $repo }}/issues">on GitHub</a>; don't put personal details in it.</p>
            @endif
        </div>
    </x-ticket>
</x-layouts.app>
