@extends('layout')

@section('title', 'Contact')

@section('content')
<section class="contact">
    <h2 class="contact-title">Contact Me</h2>
    <div class="contact-container">
        <!-- Box Info Kontak -->
        <div class="contact-info">
            <h3>Contact Information</h3>
            <p>Feel free to reach out via phone, email, or visit my location.</p>
            
            <div class="contact-details">
                <p><span>📧</span> <a href="mailto:addindasyarifah@gmail.com">addindasyarifah@gmail.com</a></p>
                <p><span>📱</span> +62 857 3643 0788</p>
                <p><span>💼</span> <a href="https://linkedin.com/in/adindasmuna" target="_blank">linkedin.com/in/adindasmuna</a></p>
                <p><span>💬</span> <a href="http://wa.me/6285736430788" target="_blank">Chat via WhatsApp</a></p>
                <p><span>📍</span> Universitas Airlangga, Surabaya, Indonesia</p>
            </div>
        </div>

        <!-- Box Form -->
        <div class="contact-form">
            <h3>Send a Message</h3>
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" rows="5" placeholder="Write your message..." required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>
@endsection
