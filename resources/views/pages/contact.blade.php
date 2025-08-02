@extends('layouts.app')

@section('title', 'Contact')

@section('content')

    <section id="single_head" class="single_head" style="background-image: url({{ asset('av/img/reception.jpg') }})">
        <div class="container">
        </div>
        <div class="navbar_label">Alex Villas Group Sales Office</div>
    </section>

    <section id="contacts_page" class="contacts_page">
        <div class="container">
            <div class="section_content">
                <div class="text_wrap">
                    <div class="title">CONTACT US</div>
                    <div class="text_content">
                        <p>Submit a request and our expert will contact you as soon as possible to discover best options
                            for you.</p>
                        <br>
                        <p>What can we help you with:</p>
                        <ul>
                            <li>Property Management & Investment <br>Opportunities</li>
                            <li>Availability & Booking Inquiries</li>
                            <li>Villa Amenities & Services</li>
                            <li>Local Attractions & Activities</li>
                            <li>Special Requests & Custom Packages</li>
                        </ul>
                    </div>
                </div>
                <div class="form_wrap">
                    <h2 class="title_h2">Send us a message</h2>
                    <form id="contactForm" action="{{ route('send.contact') }}" method="post">
                        @csrf
                        <div class="field_item">
                            <div class="number">01</div>
                            <div class="label">What’s your name?</div>
                            <input type="text" name="name" id="name" placeholder="Enter full name*" required>
                        </div>
                        <div class="field_item">
                            <div class="number">02</div>
                            <div class="label">Phone number</div>
                            <input type="text" name="phone" id="phone" placeholder="Enter phone number*" required>
                        </div>
                        <div class="field_item">
                            <div class="number">03</div>
                            <div class="label">Email address</div>
                            <input type="email" name="email" id="email" placeholder="Enter email address*" required>
                        </div>
                        <div class="field_item">
                            <div class="number">04</div>
                            <div class="label">Add your message</div>
                            <textarea name="message" id="message" rows="3" placeholder="Start typing..."></textarea>
                        </div>
                        <div class="field_item">
                            <div class="captcha-wrapper">
                                <img class="captcha-image" src="{{ captcha_src() }}" alt="captcha">
                                <input type="text" name="captcha" id="captcha" placeholder="Enter captcha" required>
                                <button type="button" onclick="refreshCaptcha()" title="Обновить">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <div class="label"></div>
                        </div>
                        {{--  Скрытые поля TODO вынеси в отдельный компонент  --}}
                        <input type="hidden" name="utm_medium" value="form_eng_1">
                        <input type="hidden" name="teg" value="New_site">
                        <input type="hidden" name="status_id" value="66336790">
                        <button type="submit" class="btn_style">Send a request</button>
                    </form>
                    <div id="contactResponse" class="response_message"></div>
                </div>
            </div>
        </div>
    </section>
@endsection
