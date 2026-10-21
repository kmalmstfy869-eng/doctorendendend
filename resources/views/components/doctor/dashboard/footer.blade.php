<footer class="footer">


    <div class="footer-brand">

        <strong>
              {{ config('app.name') }}
        </strong>

        <p>
            إدارة ظهورك الطبي، تطوير ملفك،
            ومتابعة أداء صفحتك من مكان واحد.
        </p>

    </div>


    <div class="footer-col">

        <strong>
            حسابي
        </strong>

        <a href="{{ route('doctor.profile.show') }}">
            الملف الشخصي
        </a>

        <a href="{{ route('doctor.profile_doctor') }}">
            الإعدادات
        </a>

        <a href="{{ route('doctor.subscription') }}">
            الاشتراك
        </a>

    </div>


    <div class="footer-col">

        <strong>
            تواصل معنا
        </strong>




            <a href="{{App\Support\Whatsapp::link(null)}}" target="_blank" rel="noopener noreferrer" class="whatsapp-box">

                <span class="whatsapp-icon">
                    ☎
                </span>

                تواصل معنا عبر واتساب

            </a>



    </div>


    <div class="footer-copy">

        © {{ date('Y') }}
    {{ config('app.name') }}— جميع الحقوق محفوظة

    </div>

</footer>

<script src="@assetv('js/core/csp-handlers.js')"></script>
<script src="@assetv('js/app_doctor.js')"></script>
<script src="@assetv('js/doctor_details.js')"></script>
<script src="@assetv('js/components/gallery.js')"></script>
    <script src="{{ asset('sw.js') }}"></script>
    <script src="@assetv('js/push-notifications.js')"></script>
    <script src="@assetv('js/clinic/alpine-components.js')"></script>
    @include('partials.alpine')
 @stack('scripts')
 @stack('extra_scripts')
 @stack('extra_java')
</body>

</html>
