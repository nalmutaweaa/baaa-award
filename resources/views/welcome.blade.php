@extends('layouts.app')

@php
    #arabic if the link has ?lang=ar
    $ar = request('lang') === 'ar';

    #all page texts in both languages
    $t = $ar ? [
        'title' => 'جائزة التميز المحاسبي 2027',
        'subtitle' => 'النسخة الثانية – جمعية المحاسبين والمراجعين البحرينية',
        'intro' => 'تدعو جمعية المحاسبين والمراجعين البحرينية طلبة الجامعات والخريجين الجدد للمشاركة في جائزة التميز المحاسبي 2027، التي تهدف إلى إبراز البحوث المتميزة في مجال المحاسبة والتدقيق.',
        'nav' => ['eligibility' => 'من يحق له المشاركة؟', 'requirements' => 'المتطلبات', 'topics' => 'المجالات', 'dates' => 'المواعيد'],
        'switch' => 'English',

        'eligibility' => 'من يحق له المشاركة؟',
        'eligibility_list' => [
            'طلبة السنة النهائية والخريجون الجدد من الجامعات الحكومية والخاصة في مملكة البحرين.',
            'طلبة البكالوريوس والماجستير.',
            'البحوث ومشاريع التخرج المنجزة والمعتمدة أكاديمياً خلال العامين 2025/2026 أو 2026/2027.',
        ],

        'requirements' => 'ما المستندات المطلوبة؟',
        'requirements_list' => [
            ['نموذج التسجيل:', 'استكمال النموذج الإلكتروني.'],
            ['البحث الكامل:', 'النسخة النهائية المعتمدة بصيغة PDF.'],
            ['العرض التقديمي:', 'ملف PowerPoint بصيغة PPTX وفق النموذج الرسمي للجمعية.'],
        ],
        'requirements_note' => 'تُقبل المشاركات الفردية والجماعية، ولا يجوز للمشارك الاشتراك في أكثر من بحث واحد.',

        'topics' => 'ما هي المجالات البحثية المقبولة؟',
        'topics_list' => [
            'المحاسبة المالية والإدارية ومحاسبة التكاليف',
            'التدقيق والتقارير المالية',
            'نظم المعلومات المحاسبية',
            'الحوكمة والرقابة الداخلية',
            'الاستدامة ومعايير ESG',
            'المحاسبة الضريبية والإسلامية والجنائية',
            'تحليل البيانات والتحول الرقمي والذكاء الاصطناعي',
        ],

        'start' => 'ابدأ التقديم',
        'dates' => 'المواعيد المهمة',
        'dates_list' => [
            ['1 يناير 2027', 'فتح باب المشاركة'],
            ['30 يونيو 2027', 'آخر موعد للتقديم'],
            ['يُعلن لاحقاً', 'التواصل مع أفضل الباحثين للمرحلة الثانية'],
        ],
        'template_title' => 'نموذج العرض التقديمي الرسمي',
        'template_hint' => 'استخدمه لإعداد العرض التقديمي (PPTX)',
        'download' => 'تحميل',
        'ask' => 'اسأل المساعد الذكي عن أي استفسار يخص الجائزة',
        'caption' => 'من حفل النسخة الأولى',
    ] : [
        'title' => 'Accounting Excellence Award 2027',
        'subtitle' => 'Second Edition – BAAA',
        'intro' => 'The Bahrain Accountants Association invites university students and recent graduates to participate in the Accounting Excellence Award 2027, recognizing outstanding research in accounting and auditing.',
        'nav' => ['eligibility' => 'Who is eligible?', 'requirements' => 'Requirements', 'topics' => 'Topics', 'dates' => 'Dates'],
        'switch' => 'العربية',

        'eligibility' => 'Who is eligible?',
        'eligibility_list' => [
            'Final-year university students and recent graduates from public and private universities in Bahrain.',
            "Bachelor's and Master's degree students.",
            'Research or graduation projects completed and academically approved during 2025/2026 or 2026/2027.',
        ],

        'requirements' => 'What do I need to submit?',
        'requirements_list' => [
            ['Registration Form:', 'Completed online.'],
            ['Full Research Paper:', 'Final approved version in PDF format.'],
            ['Presentation:', 'PowerPoint (PPTX) using the official BAAA template.'],
        ],
        'requirements_note' => 'Individual and group submissions are accepted. Each participant may join only one research submission.',

        'topics' => 'What research topics are accepted?',
        'topics_list' => [
            'Financial, Managerial and Cost Accounting',
            'Auditing and Financial Reporting',
            'Accounting Information Systems',
            'Governance and Internal Controls',
            'Sustainability and ESG',
            'Tax, Islamic and Forensic Accounting',
            'Data Analytics, Digital Transformation and AI',
        ],

        'start' => 'Start your submission',
        'dates' => 'Key dates',
        'dates_list' => [
            ['1 January 2027', 'Applications open'],
            ['30 June 2027', 'Submission deadline'],
            ['To be announced', 'Top researchers contacted for the second round'],
        ],
        'template_title' => 'Official Presentation Template',
        'template_hint' => 'Use it to prepare your presentation (PPTX)',
        'download' => 'Download',
        'ask' => 'Ask our AI assistant any question about the award',
        'caption' => 'From the first edition ceremony',
    ];
@endphp

@section('dir', $ar ? 'rtl' : 'ltr')

@section('navbar')
<div class="navbar">
    <img src="{{ asset('images/logo.png') }}" alt="BAAA logo">
    <span class="title">{{ $t['title'] }}</span>
    <div class="links">
        <a href="#eligibility">{{ $t['nav']['eligibility'] }}</a>
        <a href="#requirements">{{ $t['nav']['requirements'] }}</a>
        <a href="#topics">{{ $t['nav']['topics'] }}</a>
        <a href="#dates">{{ $t['nav']['dates'] }}</a>
        <a href="{{ $ar ? '/' : '/?lang=ar' }}" class="lang-btn">{{ $t['switch'] }}</a>
    </div>
</div>
@endsection

@section('content')
<div class="home">

    {{-- left: what to read --}}
    <div class="home-text">
        <h2 style="margin-bottom:4px;">{{ $t['title'] }}</h2>
        <p class="hint" style="margin-top:0;">{{ $t['subtitle'] }}</p>
        <p style="line-height:1.7;">{{ $t['intro'] }}</p>

        <h3 id="eligibility">{{ $t['eligibility'] }}</h3>
        <ul>
            @foreach ($t['eligibility_list'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>

        <h3 id="requirements">{{ $t['requirements'] }}</h3>
        <ul>
            @foreach ($t['requirements_list'] as $item)
                <li><strong>{{ $item[0] }}</strong> {{ $item[1] }}</li>
            @endforeach
        </ul>
        <p class="hint">{{ $t['requirements_note'] }}</p>

        <h3 id="topics">{{ $t['topics'] }}</h3>
        <div class="tags">
            @foreach ($t['topics_list'] as $item)
                <span class="tag">{{ $item }}</span>
            @endforeach
        </div>
    </div>

    {{-- right: what to do --}}
    <div class="home-side">
        <div class="slideshow">
            <img src="{{ asset('images/img1.jpeg') }}" class="active" alt="Award ceremony">
            <img src="{{ asset('images/img2.jpeg') }}" alt="Winners on stage">
            <img src="{{ asset('images/img3.jpeg') }}" alt="Winners on stage">
            <img src="{{ asset('images/img4.jpeg') }}" alt="Winners with certificates">
        </div>
        <p class="hint" style="text-align:center;">{{ $t['caption'] }}</p>

        <a href="/register" class="btn btn-full">{{ $t['start'] }}</a>

        <div class="side-block">
            <h4 id="dates">{{ $t['dates'] }}</h4>
            <table>
                @foreach ($t['dates_list'] as $item)
                    <tr>
                        <td><strong>{{ $item[0] }}</strong></td>
                        <td>{{ $item[1] }}</td>
                    </tr>
                @endforeach
            </table>
        </div>

        <div class="side-block">
            <div class="download-box">
                <div>
                    <strong>📄 {{ $t['template_title'] }}</strong>
                    <span>{{ $t['template_hint'] }}</span>
                </div>
                <a href="{{ asset('files/template.pptx') }}" download class="btn-outline">⬇ {{ $t['download'] }}</a>
            </div>
        </div>

        <p class="ai-link">
            💬 <a href="#" onclick="window.voiceflow.chat.open(); return false;">{{ $t['ask'] }}</a>
        </p>
    </div>

</div>

<script>
    // change photo every 3 seconds
    const photos = document.querySelectorAll('.slideshow img');
    let current = 0;

    setInterval(() => {
        photos[current].classList.remove('active');
        current = (current + 1) % photos.length;
        photos[current].classList.add('active');
    }, 3000);

    // highlight the navbar link of the section you are reading
    const navLinks = document.querySelectorAll('.navbar .links a[href^="#"]');

    function updateActive() {
        let currentId = '';
        navLinks.forEach(link => {
            const section = document.querySelector(link.getAttribute('href'));
            if (section && section.getBoundingClientRect().top < 140) {
                currentId = link.getAttribute('href');
            }
        });
        navLinks.forEach(link => {
            link.classList.toggle('active', link.getAttribute('href') === currentId);
        });
    }

    window.addEventListener('scroll', updateActive);
    updateActive();
</script>

{{-- voiceflow chatbot (floating bubble) --}}
<script type="text/javascript">
  (function(d, t) {
      var v = d.createElement(t), s = d.getElementsByTagName(t)[0];
      v.onload = function() {
        window.voiceflow.chat.load({
          verify: { projectID: '6b234e9f5245dc7ce78f840e' },
          url: 'https://general-runtime.voiceflow.com',
          voice: {
            url: 'https://runtime-api.voiceflow.com'
          }
        });
      }
      v.src = 'https://cdn.voiceflow.com/widget-next/bundle.mjs'; v.type = 'text/javascript'; s.parentNode.insertBefore(v, s);
  })(document, 'script');
</script>
@endsection