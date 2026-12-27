@extends('layouts.app')

@section('title', 'დაბრუნების პოლიტიკა • ICETECH')
@section('meta_description', 'ICETECH-ის პროდუქციის დაბრუნებისა და გაცვლის პოლიტიკა. გაიგეთ დეფექტური პროდუქციის დაბრუნების პირობები და პროცედურა.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/layout.css?v=' . filemtime(public_path('css/layout.css'))) }}">
    <link rel="stylesheet" href="{{ asset('css/return-policy.css?v=' . filemtime(public_path('css/return-policy.css'))) }}">
@endpush

@section('content')

@include('partials.breadcrumb', ['crumbs' => [
    ['label' => 'დაბრუნების პოლიტიკა', 'url' => '']
]])

<div class="policy-top">
    <h1>დაბრუნების პოლიტიკა</h1>
    <button type="button" onclick="window.print()" aria-label="პოლიტიკის დაბეჭდვა">
        <i class="bi bi-printer" aria-hidden="true"></i><span>ბეჭდვა</span>
    </button>
</div>

<div class="policy-layout">
    <nav class="policy-index" aria-label="სარჩევი">
        <details open>
            <summary><i class="bi bi-list-ul"></i>სარჩევი<i class="bi bi-chevron-down"></i></summary>
            <div>
                <a href="#general"><span>01</span>ზოგადი პირობები</a>
                <a href="#defects"><span>02</span>დეფექტური პროდუქციის დაბრუნება</a>
                <a href="#exceptions"><span>03</span>არადეფექტური პროდუქციის დაბრუნება</a>
                <a href="#exchange"><span>04</span>გაცვლა</a>
                <a href="#process"><span>05</span>დაბრუნების პროცედურა</a>
            </div>
        </details>
    </nav>
    <article class="policy-copy">
        <section id="general" aria-labelledby="general-title">
            <h2 id="general-title"><span aria-hidden="true">01</span>ზოგადი პირობები</h2>
            <p>
                ICETECH პასუხისმგებელია გაყიდული პროდუქციის ხარისხზე. ჩვენ ვიღებთ
                პასუხისმგებლობას <strong>დეფექტური ან დაზიანებული</strong> პროდუქციის
                შეცვლაზე ან სარემონტო მომსახურებაზე, კანონმდებლობით განსაზღვრული
                საგარანტიო ვადების ფარგლებში.
            </p>
        </section>

        <section id="defects" aria-labelledby="defects-title">
            <h2 id="defects-title"><span aria-hidden="true">02</span>დეფექტური პროდუქციის დაბრუნება</h2>
            <p>
                თუ მიღებული პროდუქტი <strong>ქარხნულად დეფექტურია ან არ შეესაბამება შეკვეთას</strong>,
                გაქვთ უფლება მოითხოვოთ დაბრუნება ან შეცვლა შემდეგი პირობების დაცვით:
            </p>
            <ul>
                <li>დაბრუნების მოთხოვნა წარდგენილ უნდა იქნეს <strong>14 კალენდარული დღის</strong> განმავლობაში მიღებიდან</li>
                <li>პროდუქტი უნდა იყოს ორიგინალ შეფუთვაში, სრული კომპლექტაციით</li>
                <li>დეფექტი არ უნდა იყოს გამოწვეული მომხმარებლის მიერ არასწორი გამოყენებით</li>
                <li>ფოტო ან ვიდეო მტკიცებულება დეფექტის შესახებ სასარგებლოა პროცესის დასაჩქარებლად</li>
            </ul>
        </section>

        <section id="exceptions" aria-labelledby="exceptions-title">
            <h2 id="exceptions-title"><span aria-hidden="true">03</span>არადეფექტური პროდუქციის დაბრუნება</h2>
            <p>
                კომერციული მოწყობილობები, რომლებიც <strong>სწორად მუშაობენ და შეესაბამებიან
                შეკვეთის სპეციფიკაციებს</strong>, დაბრუნებას არ ექვემდებარება. გთხოვთ,
                შეძენამდე დაგვიკავშირდეთ ნებისმიერი კითხვის შემთხვევაში.
            </p>
        </section>

        <section id="exchange" aria-labelledby="exchange-title">
            <h2 id="exchange-title"><span aria-hidden="true">04</span>გაცვლა</h2>
            <p>
                დეფექტური პროდუქტის შემთხვევაში, ICETECH გთავაზობთ <strong>ანალოგიური
                პროდუქტით შეცვლას</strong> ხელმისაწვდომობის გათვალისწინებით. გაცვლის
                პირობები იგივეა, რაც დაბრუნებისთვის.
            </p>
        </section>

        <section id="process" aria-labelledby="process-title">
            <h2 id="process-title"><span aria-hidden="true">05</span>დაბრუნების პროცედურა</h2>
            <ol>
                <li>დაგვიკავშირდით ელ.ფოსტაზე <a href="mailto:info@icetech.ge">info@icetech.ge</a> ან ტელეფონზე <a href="tel:+995511555888">+995 511 555 888</a></li>
                <li>მიუთითეთ შეკვეთის ნომერი, პრობლემის აღწერა და ფოტო/ვიდეო</li>
                <li>ჩვენი გუნდი დაგიკავშირდებათ <strong>2 სამუშაო დღის</strong> განმავლობაში</li>
                <li>მოგარგებული გადაწყვეტილების შემდეგ განხორციელდება პროდუქტის გადაგზავნა ან შეცვლა</li>
            </ol>
        </section>
    </article>
    <aside class="policy-contact">
        <h3>გაქვთ კითხვები?</h3>
        <p>დაბრუნების შესახებ ნებისმიერი კითხვისთვის დაგვიკავშირდით.</p>
        <a href="tel:+995511555888"><i class="bi bi-telephone"></i>+995 511 555 888</a>
        <a href="mailto:info@icetech.ge"><i class="bi bi-envelope"></i>info@icetech.ge</a>
        <a href="{{ route('contact') }}">კონტაქტი <i class="bi bi-arrow-up-right"></i></a>
    </aside>
</div>
@endsection

@push('scripts')
<script>
    const policyIndex = document.querySelector('.policy-index details');
    const compactIndex = matchMedia('(max-width: 991px)');
    function setIndexLayout() {
        policyIndex.open = !compactIndex.matches;
    }
    setIndexLayout();
    compactIndex.addEventListener('change', setIndexLayout);
    policyIndex.querySelectorAll('a').forEach(link => link.addEventListener('click', setIndexLayout));
</script>
@endpush
