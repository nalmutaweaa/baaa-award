@extends('layouts.app')

@php
    #arabic if the link has ?lang=ar
    $ar = request('lang') === 'ar';

    #all page texts in both languages
    $t = $ar ? [
        'title' => 'جائزة التميز المحاسبي 2027',
        'subtitle' => 'النسخة الثانية – جمعية المحاسبين والمراجعين البحرينية',
        'intro' => 'تدعو جمعية المحاسبين والمراجعين البحرينية طلبة الجامعات والخريجين الجدد للمشاركة في جائزة التميز المحاسبي 2027، التي تهدف إلى إبراز البحوث المتميزة في مجال المحاسبة والتدقيق.',
        'nav' => ['eligibility' => 'الأهلية', 'rules' => 'الشروط', 'requirements' => 'المستندات', 'template' => 'النموذج', 'topics' => 'المجالات', 'dates' => 'المواعيد', 'contact' => 'تواصل معنا'],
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
            ['العرض التقديمي:', 'ملف PDF مُعد وفق النموذج الرسمي للجمعية.'],
        ],
        'steps_title' => 'طريقة إعداد العرض التقديمي:',
        'steps_list' => [
            'حمّل نموذج العرض التقديمي الرسمي (PowerPoint) واملأه.',
            'لا تذكر أي معلومات شخصية في العرض، مثل الاسم أو الجامعة أو أسماء أعضاء الفريق.',
            'احفظ العرض بصيغة PDF.',
            'تُرفع جميع المستندات بصيغة PDF فقط.',
        ],

        'rules' => 'ما هي الشروط العامة للمشاركة؟',
        'rules_list' => [
            'أن يكون البحث أو المشروع مكتملاً ومرتبطاً مباشرة بالمحاسبة أو التدقيق.',
            'تُقبل المشاركات الفردية والجماعية، ولا يجوز إدراج أي مشارك في أكثر من بحث واحد.',
            'أن يكون التقرير البحثي والعرض التقديمي باللغة الإنجليزية أو العربية.',
            'الالتزام بنموذج العرض الرسمي وتقديم التقرير البحثي الكامل قبل الموعد النهائي.',
            'أن يكون البحث أصيلاً، مع توثيق المصادر واحترام حقوق الملكية الفكرية.',
            'الإفصاح عن جميع أعضاء الفريق والحصول على موافقتهم.',
            'لا تُقبل البحوث الفائزة في النسخة السابقة.',
        ],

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
        'closed' => 'التقديم مغلق',
        'dates' => 'المواعيد المهمة',
        'dates_list' => [
            ['1/1/2027', 'فتح باب المشاركة'],
            ['30/6/2027', 'آخر موعد للتقديم'],
            ['يُعلن لاحقاً', 'التواصل مع أفضل الباحثين للمرحلة الثانية'],
        ],
        'template_title' => 'نموذج العرض التقديمي الرسمي',
        'template_hint' => 'املأ النموذج ثم احفظه بصيغة PDF قبل رفعه',
        'download' => 'تحميل',
        'ask' => 'اسأل عن أي استفسار يخص الجائزة',
        'caption' => 'من حفل النسخة الأولى',
        'contact' => 'تواصل معنا',
        'phone' => 'الهاتف:',
        'email' => 'البريد الإلكتروني:',
        'ai' => 'المساعد الذكي:',
    ] : [
        'title' => 'Accounting Excellence Award 2027',
        'subtitle' => 'Second Edition – BAAA',
        'intro' => 'The Bahrain Accountants Association invites university students and recent graduates to participate in the Accounting Excellence Award 2027, recognizing outstanding research in accounting and auditing.',
        'nav' => ['eligibility' => 'Eligibility', 'rules' => 'Rules', 'requirements' => 'Documents', 'template' => 'Template', 'topics' => 'Topics', 'dates' => 'Dates', 'contact' => 'Contact'],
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
            ['Presentation:', 'PDF prepared using the official BAAA template.'],
        ],
        'steps_title' => 'How to prepare your presentation:',
        'steps_list' => [
            'Download the official presentation template (PowerPoint) and fill it in.',
            'Do not include any personal information in the presentation, such as your name, university or team members.',
            'Save the presentation as a PDF.',
            'All documents must be submitted as PDF files only.',
        ],

        'rules' => 'What are the general rules?',
        'rules_list' => [
            'The research or project must be complete and directly related to accounting or auditing.',
            'Individual and group submissions are accepted; no participant may be listed on more than one submission.',
            'The research report and presentation must be in English or Arabic.',
            'Use the official presentation template and submit the full research report before the deadline.',
            'The research must be original, with sources cited and intellectual property respected.',
            'All team members must be disclosed and must give their consent.',
            'Research that won in the previous edition is not accepted.',
        ],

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
        'closed' => 'Submissions are closed',
        'dates' => 'Key dates',
        'dates_list' => [
            ['1/1/2027', 'Applications open'],
            ['30/6/2027', 'Submission deadline'],
            ['TBA', 'Top researchers contacted for second round'],
        ],
        'template_title' => 'Official Presentation Template',
        'template_hint' => 'Fill it in, then save it as a PDF before uploading',
        'download' => 'Download',
        'ask' => 'Ask any question about the award',
        'caption' => 'From the first edition ceremony',
        'contact' => 'Contact us',
        'phone' => 'Phone:',
        'email' => 'Email:',
        'ai' => 'AI assistant:',
    ];
@endphp

@section('dir', $ar ? 'rtl' : 'ltr')

@section('navbar')
<div class="navbar">
    <img src="{{ asset('images/logo.png') }}" alt="BAAA logo">
    <span class="title">{{ $t['title'] }}</span>
    <div class="links">
        @foreach ($t['nav'] as $id => $label)
            <a href="#{{ $id }}">{{ $label }}</a>
        @endforeach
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

        <section class="sec" id="eligibility">
        <h3>{{ $t['eligibility'] }}</h3>
        <ul>
            @foreach ($t['eligibility_list'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
        </section>

        <section class="sec" id="rules">
        <h3>{{ $t['rules'] }}</h3>
        <ul>
            @foreach ($t['rules_list'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
        </section>

        <section class="sec" id="requirements">
        <h3>{{ $t['requirements'] }}</h3>
        <ul>
            @foreach ($t['requirements_list'] as $item)
                <li><strong>{{ $item[0] }}</strong> {{ $item[1] }}</li>
            @endforeach
        </ul>
        <p style="margin:10px 0 4px; font-size:14px;"><strong>{{ $t['steps_title'] }}</strong></p>
        <ol style="margin:0; padding-inline-start:20px; line-height:1.8; font-size:14px;">
            @foreach ($t['steps_list'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ol>

        <div class="download-box sec-target" id="template" style="margin-top:16px;">
            <div>
                <strong>📄 {{ $t['template_title'] }}</strong>
                <span>{{ $t['template_hint'] }}</span>
            </div>
            <a href="{{ asset('images/Submission%20Template.pptx') }}" download="Submission Template.pptx" class="btn-outline">⬇ {{ $t['download'] }}</a>
        </div>
        </section>
    </div>

    {{-- right: what to do --}}
    <div class="home-side">
        <div class="slideshow">
            <img src="{{ asset('images/img1.jpeg') }}" class="active" alt="Award ceremony">
            <img src="{{ asset('images/img2.jpeg') }}" alt="Award ceremony">
            <img src="{{ asset('images/img3.jpeg') }}" alt="Award ceremony">
            <img src="{{ asset('images/img4.jpeg') }}" alt="Award ceremony">
        </div>
        <p class="hint" style="text-align:center;">{{ $t['caption'] }}</p>

        <div class="side-block sec-target" id="topics">
            <h4>{{ $t['topics'] }}</h4>
            <div class="tags">
                @foreach ($t['topics_list'] as $item)
                    <span class="tag">{{ $item }}</span>
                @endforeach
            </div>
        </div>

        <div class="side-block sec-target" id="dates">
            <h4>{{ $t['dates'] }}</h4>
            <table>
                @foreach ($t['dates_list'] as $item)
                    <tr>
                        <td><strong>{{ $item[0] }}</strong></td>
                        <td>{{ $item[1] }}</td>
                    </tr>
                @endforeach
            </table>
        </div>

        <div class="side-block sec-target contact" id="contact">
            <h4>{{ $t['contact'] }}</h4>
            <p>📞 {{ $t['phone'] }} <a href="tel:+97366999200" dir="ltr">+973 66999200</a></p>
            <p>✉️ {{ $t['email'] }} <a href="mailto:admin@bahrainaccountants.com">admin@bahrainaccountants.com</a></p>
            <p>💬 {{ $t['ai'] }} <a href="#" onclick="window.voiceflow.chat.open(); return false;">{{ $t['ask'] }}</a></p>
        </div>

        @if (\App\Models\Setting::submissionsClosed())
            <span class="btn btn-full btn-closed">{{ $t['closed'] }}</span>
        @else
            <a href="/register" class="btn btn-full">{{ $t['start'] }}</a>
        @endif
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
        let closest = -Infinity;
        navLinks.forEach(link => {
            const section = document.querySelector(link.getAttribute('href'));
            const top = section ? section.getBoundingClientRect().top : Infinity;
            if (top < 140 && top > closest) {
                closest = top;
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