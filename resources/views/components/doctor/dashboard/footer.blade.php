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

<script src="{{ asset('js/app_doctor.js') }}"></script>
<script src="{{ asset('js/doctor_details.js') }}"></script>
<script src="{{ asset('js/components/gallery.js') }}"></script>
    <script src="{{ asset('sw.js') }}"></script>
    <script src="{{ asset('js/push-notifications.js') }}"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.16.2/dist/cdn.min.js" integrity="sha384-hTDKg8MgHALzleab34+W1b6UpW6tektVmHXleL5Ztz8x2WFIJeaJp6ixjNBjbrDY" crossorigin="anonymous"></script>
 @stack('scripts')
 @stack('extra_scripts')
 @stack('extra_java')
</body>

</html>
