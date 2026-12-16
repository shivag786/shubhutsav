<section class="cta-band" style="background-image:linear-gradient(rgba(74,8,25,.82),rgba(74,8,25,.82)),url('{{ img_url(setting('cta_image')) }}')">
  <div class="container reveal zoom">
    <span class="script">{{ setting('cta_kicker', 'Ready to Celebrate?') }}</span>
    <h2>{{ setting('cta_title', "Let's Plan Your Dream Wedding Together") }}</h2>
    <p>{{ setting('cta_text') }}</p>
    <div class="hero-btns" style="justify-content:center">
      <a href="{{ tel_link() }}" class="btn btn-gold"><i class="fa-solid fa-phone"></i> Call {{ setting('phone_display') }}</a>
      <a href="{{ wa_link('Hi, I want a free consultation') }}" target="_blank" class="btn btn-outline"><i class="fa-brands fa-whatsapp"></i> WhatsApp Us</a>
    </div>
  </div>
</section>
