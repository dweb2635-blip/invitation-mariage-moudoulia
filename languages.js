
'use strict';
const translations = [
 ['.photo-notice-label','A KIND REQUEST','رجاء من القلب'],
 ['#photo-notice-title','Memories held in our hearts','ذكريات تبقى في القلوب'],
 ['.photo-notice-rule','Please refrain from taking photos during our wedding.','نرجو منكم عدم التقاط الصور خلال حفل زفافنا.'],
 ['.photo-notice-message','To preserve the privacy of this beautiful day, we kindly ask you to keep your cameras and phones tucked away and enjoy these moments with us.','حفاظاً على خصوصية هذا اليوم الجميل، نرجو منكم إبقاء الهواتف والكاميرات جانباً والاستمتاع معنا بكل لحظة من هذه الفرحة.'],
 ['.photo-notice-thanks','Thank you from the bottom of our hearts for your understanding and thoughtfulness.','شكراً من القلب لتفهمكم ولطفكم ومراعاتكم لرغبتنا.'],
 ['.skip','Go to the invitation','الانتقال إلى الدعوة'],
 ['.welcome-intro','Mr and Mrs Moudoulia<br>invite you to the wedding of their son Islem','السيد والسيدة مودوليا<br>يدعوانكم إلى حفل زفاف ابنهما إسلام'],
 ['.welcome-names, .names','Islem <span>&</span> Manel','إسلام <span>و</span> منال'],
 ['.signature','Islem <span>&</span> Manel','إسلام <span>و</span> منال'],
 ['.welcome-foot, .hero-date','26 DECEMBER 2026','26 ديسمبر 2026'],
 ['.seal-caption','Open our invitation','افتحوا دعوتنا'],
 ['.nav nav a[href="#date"]','The date','الموعد'],
 ['.nav nav a[href="#programme"]','The moments','البرنامج'],
 ['.nav nav a[href="#lieu"]','The venue','المكان'],
 ['.vertical-note','LOVE, FOREVER','الحب، إلى الأبد'],
 ['.invocation','In the name of Allah, the Most Gracious, the Most Merciful','بسم الله الرحمن الرحيم'],
 ['.hero-content>.eyebrow','MR AND MRS MOUDOULIA INVITE YOU TO THE WEDDING OF THEIR SON ISLEM','السيد والسيدة مودوليا يدعوانكم إلى حفل زفاف ابنهما إسلام'],
 ['.romantic','Two hearts, one story,<br>a future to share…','قلبان، وحكاية واحدة،<br>ومستقبل يجمعنا…'],
 ['.discover','DISCOVER THE INVITATION <span aria-hidden="true">↓</span>','اكتشفوا الدعوة <span aria-hidden="true">↓</span>'],
 ['.invitation-frame>.eyebrow','HAPPINESS IS MEANT TO BE SHARED','الفرحة تكتمل بمشاركتكم'],
 ['.invitation-frame h2','And you are part of it.','وأنتم جزء منها.'],
 ['.invitation-message','With great joy, Mr and Mrs Moudoulia invite you to celebrate the wedding of their son Islem and share a day filled with love and happiness.','بكل فرح وسرور، يدعوكم السيد والسيدة مودوليا للاحتفال بزفاف ابنهما إسلام ومشاركتهما يوماً مليئاً بالحب والسعادة.'],
 ['.invitation-date-label','The wedding will take place on','سيكون موعد الزفاف يوم'],
 ['.invitation-date','Saturday, 26 December 2026','السبت 26 ديسمبر 2026'],
 ['.invitation-time','At <strong><time datetime="2026-12-26T15:00:00+01:00">3:00 pm</time></strong>','على الساعة <strong><time datetime="2026-12-26T15:00:00+01:00">٣ مساءً</time></strong>'],
 ['.invitation-family','The Moudoulia family','عائلة مودوليا'],
 ['#date>.eyebrow','THE BEGINNING OF OUR FOREVER','بداية رحلتنا معاً'],
 ['#date>h2','Save the date','احفظوا هذا الموعد'],
 ['.date-display>span:first-child','SATURDAY','السبت'],
 ['.date-display>span:last-child','DECEMBER<br>2026','ديسمبر<br>2026'],
 ['.wedding-calendar caption','December <span>2026</span>','ديسمبر <span>2026</span>'],
 ['.wedding-day>.sr-only',' : our wedding day',' : يوم زفافنا'],
 ['.calendar-note','Saturday, 26 December','السبت 26 ديسمبر'],
 ['#count-caption','Countdown to 26 December.','العد التنازلي حتى 26 ديسمبر.'],
 ['#days+span','Days','أيام'], ['#hours+span','Hours','ساعات'], ['#minutes+span','Minutes','دقائق'], ['#seconds+span','Seconds','ثوانٍ'],
 ['#programme .eyebrow','MOMENTS TO CHERISH','لحظات جميلة نشاركها'],
 ['#programme h2','A day of beautiful moments','يوم مليء باللحظات الجميلة'],
 ['#programme .section-heading>p:last-child','The warmth of reuniting. The joy of being together.','دفء اللقاء وفرحة اجتماعنا معاً.'],
 ['.moment-point:nth-child(1) h3','Coffee','القهوة'],
 ['.moment-point:nth-child(1) p','Coffee to welcome one another, exchange smiles and begin this beautiful celebration.','نلتقي على فنجان قهوة، ونتبادل الابتسامات لنبدأ هذا الاحتفال الجميل.'],
 ['.moment-point:nth-child(2) h3','Dinner','العشاء'],
 ['.moment-point:nth-child(2) p','We will continue the celebration with a welcoming dinner and the joy of being together.','نواصل الاحتفال حول عشاء يجمعنا في أجواء من الفرح والسعادة.'],
 ['.moment-point:nth-child(3) h3','Tea','الشاي'],
 ['.moment-point:nth-child(3) p','A gentle moment over tea, to enjoy the happiness of being together.','لحظة هادئة حول الشاي، نستمتع فيها بفرحة وجودنا معاً.'],
 ['.venue-copy>.eyebrow','OUR WEDDING VENUE','مكان حفل زفافنا'],
 ['#venue-title','<span class="venue-type">Reception hall</span>Aya','<span class="venue-type">قاعة الأفراح</span>آية'],
 ['.venue-address','El Kharrouba, Boumerdès Province, Algeria','الخروبة، ولاية بومرداس، الجزائر'],
 ['.venue-time','Celebration begins: <time datetime="2026-12-26T15:00:00+01:00">3:00 pm</time>','بداية الحفل: <time datetime="2026-12-26T15:00:00+01:00">الساعة ٣ مساءً</time>'],
 ['#maps-link','View location <span aria-hidden="true">↗</span><span class="sr-only"> (new tab)</span>','عرض الموقع <span aria-hidden="true">↗</span><span class="sr-only"> (نافذة جديدة)</span>'],
 ['.venue-gallery>.eyebrow','DISCOVER THE VENUE','اكتشفوا المكان'],
 ['#gallery-title','Discover our reception venue','اكتشفوا مكان احتفالنا'],
 ['.venue-videos>.eyebrow','A GLIMPSE OF THE VENUE','لمحة عن المكان'],
 ['#videos-title','Discover the venue on video','اكتشفوا المكان بالفيديو'],
 ['.venue-video-card:nth-child(1) figcaption','A first glimpse','نظرة أولى'],
 ['.venue-video-card:nth-child(2) figcaption','A tour of the venue','جولة في القاعة'],
 ['.closing>.eyebrow','BY OUR SIDE, SIMPLY','معنا في أجمل لحظاتنا'],
 ['.closing h2','Your presence is<br>our greatest gift.','حضوركم هو<br>أجمل هدية لنا.'],
 ['.closing>p:not([class])','The Moudoulia family would be honoured to welcome you to celebrate the wedding of their son Islem. Thank you for sharing this special moment and making the day even more beautiful with your presence.','تتشرف عائلة مودوليا باستقبالكم للاحتفال بزفاف ابنها إسلام. شكراً لمشاركتكم هذه اللحظة المميزة وإضفاء الفرح على هذا اليوم بحضوركم.'],
 ['.with-love','With all our affection,','مع خالص محبتنا،'],
 ['footer>p','26 · 12 · 2026 <span>—</span> A STORY FOR A LIFETIME','26 · 12 · 2026 <span>—</span> حكاية تدوم مدى الحياة'],
 ['#replay','Replay the invitation','إعادة فتح الدعوة']
];
const records = translations.flatMap(([selector,en,ar]) => [...document.querySelectorAll(selector)].map(element => ({element,fr:element.innerHTML,en,ar})));
const ui = {
 fr:{play:'Écouter',pause:'Pause',musicPlay:'Écouter la musique',musicPause:'Mettre la musique en pause',galleryPlay:'Reprendre le défilement automatique',galleryPause:'Mettre le défilement automatique en pause',ended:'Le grand jour est arrivé. Place à notre nouvelle histoire !'},
 en:{play:'Play',pause:'Pause',musicPlay:'Play music',musicPause:'Pause music',galleryPlay:'Resume slideshow',galleryPause:'Pause slideshow',ended:'The big day is here. Our new story begins!'},
 ar:{play:'تشغيل',pause:'إيقاف مؤقت',musicPlay:'تشغيل الموسيقى',musicPause:'إيقاف الموسيقى مؤقتاً',galleryPlay:'استئناف عرض الصور',galleryPause:'إيقاف عرض الصور مؤقتاً',ended:'حلّ يومنا الكبير. تبدأ حكايتنا الجديدة!'}
};
window.weddingLanguage='fr';
window.weddingText=key=>ui[window.weddingLanguage][key];
const attributes=[
 ['#welcome, #open-invitation','aria-label','Open our invitation','افتحوا دعوتنا'],
 ['.nav nav','aria-label','Main navigation','التنقل الرئيسي'],
 ['.nav .monogram','aria-label','Manel and Islem, home','منال وإسلام، الصفحة الرئيسية'],
 ['.wedding-calendar table','aria-label','December 2026 calendar, wedding on Saturday 26','تقويم ديسمبر 2026، الزفاف يوم السبت 26'],
 ['.countdown','aria-label','Time remaining until the wedding','الوقت المتبقي حتى الزفاف'],
 ['#gallery-track','aria-label','Photos of Aya reception hall','صور قاعة أفراح آية'],
 ['#gallery-track','aria-roledescription','carousel','عرض صور'],
 ['#gallery-prev','aria-label','Previous photo','الصورة السابقة'],
 ['#gallery-next','aria-label','Next photo','الصورة التالية'],
 ['.venue-video-card:nth-child(1) video','aria-label','First video of Aya reception hall','الفيديو الأول لقاعة أفراح آية'],
 ['.venue-video-card:nth-child(2) video','aria-label','Second video of Aya reception hall','الفيديو الثاني لقاعة أفراح آية']
].flatMap(([selector,attribute,en,ar])=>[...document.querySelectorAll(selector)].map(element=>({element,attribute,fr:element.getAttribute(attribute),en,ar})));
const weekdays={fr:['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'],en:['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],ar:['الاثنين','الثلاثاء','الأربعاء','الخميس','الجمعة','السبت','الأحد']};
function setWeddingLanguage(language){
 if(!ui[language])return;
 window.weddingLanguage=language;
 document.documentElement.lang=language;
 document.documentElement.dir=language==='ar'?'rtl':'ltr';
 records.forEach(record=>{record.element.innerHTML=record[language]});
 attributes.forEach(record=>record.element.setAttribute(record.attribute,record[language]));
 document.querySelectorAll('.wedding-calendar th abbr').forEach((element,index)=>{element.title=weekdays[language][index];element.textContent=language==='ar'?weekdays.ar[index]:weekdays[language][index].slice(0,3)});
 document.querySelectorAll('.gallery-slide').forEach((element,index)=>{
  element.setAttribute('aria-roledescription',language==='ar'?'صورة':language==='en'?'slide':'diapositive');
  element.setAttribute('aria-label',`${index+1} ${language==='ar'?'من':language==='en'?'of':'sur'} ${document.querySelectorAll('.gallery-slide').length}`);
  element.querySelector('img').alt=language==='ar'?`قاعة أفراح آية، صورة ${index+1}`:language==='en'?`Aya reception hall, photo ${index+1}`:`Salle des fêtes Aya, photo ${index+1}`;
 });
 document.querySelector('.welcome-card').dataset.heading={fr:'CÉLÉBRATION DE NOTRE MARIAGE',en:'THE WEDDING CELEBRATION',ar:'احتفال زفافنا'}[language];
 document.title='Invitation mariage Moudoulia';
 document.querySelector('meta[name="description"]').content={fr:'Monsieur et Madame Moudoulia vous invitent au mariage de leur fils Islem avec Manel, le 26 décembre 2026 à El Kharrouba.',en:'Mr and Mrs Moudoulia invite you to the wedding of their son Islem and Manel on 26 December 2026 in El Kharrouba.',ar:'يدعوكم السيد والسيدة مودوليا إلى زفاف ابنهما إسلام ومنال يوم 26 ديسمبر 2026 في الخروبة.'}[language];
 document.querySelectorAll('[data-language]').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.language===language)));
 try{localStorage.setItem('wedding-language',language)}catch{}
 window.dispatchEvent(new Event('weddinglanguagechange'));
}
document.querySelectorAll('[data-language]').forEach(button=>button.addEventListener('click',()=>setWeddingLanguage(button.dataset.language)));
let savedLanguage='fr';try{savedLanguage=localStorage.getItem('wedding-language')||'fr'}catch{}
setWeddingLanguage(savedLanguage);
