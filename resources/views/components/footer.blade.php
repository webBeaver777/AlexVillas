<div class="hidden"></div>

<footer id="footer">
    <div class="container">
        <div class="footer_sections">
            <div class="contacts_content">
                <div class="title">Contact us</div>
                <div class="contacts_item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M21 4.5H3C2.17157 4.5 1.5 5.17157 1.5 6V18C1.5 18.8284 2.17157 19.5 3 19.5H21C21.8284 19.5 22.5 18.8284 22.5 18V6C22.5 5.17157 21.8284 4.5 21 4.5ZM19.35 6L12 11.085L4.65 6H19.35ZM3 18V6.6825L11.5725 12.615C11.8296 12.7934 12.1704 12.7934 12.4275 12.615L21 6.6825V18H3Z"
                            fill="#FDB525" />
                    </svg>
                    <a href="mailto:Sales@alex.villas" class="contacts_link">Sales@alex.villas</a>
                    <div class="contacts_text">Share your questions or ideas, and we’ll respond quickly.</div>
                </div>
                <div class="contacts_item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M19.5001 21.75H19.3726C4.63507 20.9025 2.54257 8.4675 2.25007 4.6725C2.20247 4.07657 2.39399 3.48619 2.78236 3.03169C3.17072 2.57719 3.724 2.29593 4.32007 2.25H8.45257C9.06728 2.24941 9.62013 2.62392 9.84757 3.195L10.9876 6C11.2119 6.55736 11.0821 7.19483 10.6576 7.62L9.06007 9.2325C9.57121 12.1372 11.8417 14.4137 14.7451 14.9325L16.3726 13.32C16.8042 12.9001 17.445 12.779 18.0001 13.0125L20.8276 14.145C21.3898 14.3795 21.7544 14.9308 21.7501 15.54V19.5C21.7501 20.7426 20.7427 21.75 19.5001 21.75ZM4.50007 3.75C4.08586 3.75 3.75007 4.08579 3.75007 4.5V4.56C4.09507 9 6.30757 19.5 19.4551 20.25C19.6541 20.2623 19.8498 20.1949 19.999 20.0626C20.1481 19.9303 20.2385 19.744 20.2501 19.545V15.54L17.4226 14.4075L15.2701 16.545L14.9101 16.5C8.38507 15.6825 7.50007 9.1575 7.50007 9.09L7.45507 8.73L9.58507 6.5775L8.46007 3.75H4.50007Z"
                            fill="#FDB525" />
                    </svg>
                    <a href="tel:+966546303318" class="contacts_link">+966546303318</a>
                    <div class="contacts_text">Contact us directly for immediate assistance.</div>
                </div>
                <div class="contacts_item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12 1.5H21C21.8281 1.50083 22.4992 2.17192 22.5 3V22.5H1.5V12C1.50083 11.1719 2.17192 10.5008 3 10.5H10.5V3C10.5008 2.17192 11.1719 1.50083 12 1.5ZM13.5 5.5H15V7H13.5V5.5ZM18 5.5H19.5V7H18V5.5ZM15 10H13.5V11.5H15V10ZM18 10H19.5V11.5H18V10ZM15 14.5H13.5V16H15V14.5ZM18 14.5H19.5V16H18V14.5ZM6.75 21V15.75H9.75V21H6.75ZM11.25 21H21V3H12V12H3V21H5.25V15C5.25 14.5858 5.58579 14.25 6 14.25H10.5C10.9142 14.25 11.25 14.5858 11.25 15V21Z"
                            fill="#FDB525" />
                    </svg>
                    <div class="contacts_link">ALEX VILLAS SALES OFFICE
                        Jl. Echo Beach No.2, Tibubeneng,
                        Kec. Kuta Utara, Kabupaten Badung, Bali 80361
                    </div>
                    <div class="contacts_text">Visit us for personalized consultations and advice.</div>
                </div>
            </div>
            <div class="section_content">
                <div class="footer_column logo_column">
                    <img src="{{ asset('av/img/footer_logo_2.svg') }}" alt="" class="footer_logo">
                    <div class="footer_text">Invest with confidence – secure high-yield real estate investments with up
                        to 10-16% ROI.
                    </div>
                </div>
                <div class="footer_column">
                    <div class="footer_title">Site navigation</div>
                    <nav>
                        <ul>
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li><a href="{{ route('about.index') }}">About</a></li>
                            <li><a href="{{ route('contact') }}">Contact us</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="footer_column">
                    <div class="footer_title">Our developments</div>
                    <nav>
                        <ul>
                            @foreach (\App\Models\Complex::all() as $complex)
                                <li><a href="{{ route('complex.show', $complex->id) }}">{{ $complex->name }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                </div>
                <div class="footer_column">
                    <a href="#" class="social_link"><img src="{{ asset('av/img/youtube.svg') }}" alt="">
                        Youtube</a>
                    <nav>
                        <ul>
                            <li><a href="https://www.youtube.com/@alexvillasgroup/videos" target="_blank">High Yield
                                    Investments</a></li>
                            <li><a href="https://www.youtube.com/channel/UCnNWmXP2MnEUhorjTy0tz7Q" target="_blank">Alex
                                    Shtefan</a></li>
                        </ul>
                    </nav>
                    <br>
                    <br>
                    <a href="#" class="social_link"><img src="{{ asset('av/img/inst.svg') }}" alt="">
                        Instagram</a>
                    <nav>
                        <ul>
                            <li><a href="#">@alexvillasgroup</a></li>
                            <li><a href="#">@alexshtefan</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="footer_down">
            <nav>
                <ul>
                    {{--                    <li><a href="#">Privacy Policy</a></li> --}}
                    {{--                    <li><a href="#">Public offer</a></li> --}}
                </ul>
            </nav>
            <div class="copyright">Alex Villas Group. 2025</div>
        </div>
    </div>
</footer>
