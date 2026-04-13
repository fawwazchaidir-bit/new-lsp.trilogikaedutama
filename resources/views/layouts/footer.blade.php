<!-- Your page content -->

<!-- Footer -->
<footer class="text-lg-start text-muted" style="background-color: #23242a;">
    <!-- Section: Social media -->
    <section class="d-flex justify-content-center p-4">
    </section>
    <!-- Section: Social media -->

    <!-- Section: Links  -->

    <!-- Section: Links  -->

    <!-- Copyright -->
    <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
        © 2024 Copyright:
        <a class="text-reset fw-bold" href="https://trilogikaedutama.id">Trilogika Edutama</a>
    </div>
    <!-- Copyright -->
</footer>

<!-- Placeholder for WhatsApp widget -->
<div id="WhatsApp"></div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="{{ asset('front') }}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('front') }}/assets/js/owl-carousel.js"></script>
<script src="{{ asset('front') }}/assets/js/lightbox.js"></script>
<script src="{{ asset('front') }}/assets/js/tabs.js"></script>
<script src="{{ asset('front') }}/assets/js/video.js"></script>
<script src="{{ asset('front') }}/assets/js/slick-slider.js"></script>
<script src="{{ asset('front') }}/assets/js/custom.js"></script>
<script src="{{ asset('front/assets/js/floating-wpp.min.js') }}"></script>
@yield('script')
<script>
    $(function() {
        $('#WhatsApp').floatingWhatsApp({
            phone: '6285701246319',
            position: 'right',
            popupMessage: 'Hallo kak, Ada yang bisa kami bantu?',
            showPopup: true,
            zIndex: 99,
        });
    });
</script>
</body>

</html>
