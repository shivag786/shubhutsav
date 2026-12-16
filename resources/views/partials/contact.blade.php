<section id="contact">
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'Get In Touch', 'title' => 'Book Your Free Consultation'])
    <div class="contact-grid reveal zoom">
      <div class="contact-info">
        <span class="script">{{ setting('site_name') }}</span>
        <h3>Let's Talk About Your Big Day</h3>
        <p>Fill in the form or reach us directly – our planner will get back to you within 24 hours.</p>
        <div class="ci"><i class="fa-solid fa-phone"></i><div><small>Call Us</small><a href="{{ tel_link() }}">{{ setting('phone_display') }}</a></div></div>
        <div class="ci"><i class="fa-brands fa-whatsapp"></i><div><small>WhatsApp</small><a href="{{ wa_link() }}" target="_blank">{{ setting('phone_display') }}</a></div></div>
        <div class="ci"><i class="fa-solid fa-envelope"></i><div><small>Email</small><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></div></div>
        <div class="ci"><i class="fa-solid fa-location-dot"></i><div><small>Address</small>{{ setting('address') }}</div></div>
        <div class="ci"><i class="fa-solid fa-clock"></i><div><small>Working Hours</small>{{ setting('hours') }}</div></div>
        <div class="socials">
          @foreach (['instagram' => 'fa-instagram', 'facebook' => 'fa-facebook-f', 'youtube' => 'fa-youtube', 'pinterest' => 'fa-pinterest-p'] as $k => $ic)
            @if (setting($k))<a href="{{ setting($k) }}" target="_blank" aria-label="{{ ucfirst($k) }}"><i class="fa-brands {{ $ic }}"></i></a>@endif
          @endforeach
        </div>
      </div>
      <form class="enquiry-form" id="enquiry" method="POST" action="{{ route('enquiry.store') }}#contact">
        @csrf
        <h3>Send an Enquiry</h3>
        @if (session('enquiry_sent'))
          <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><div><b>Thank you, {{ session('enquiry_sent.name') }}!</b> Your enquiry has been received. Our planner will call you within 24 hours.<br>
            <a href="{{ session('enquiry_sent.wa') }}" target="_blank" class="btn btn-maroon" style="background:#25D366"><i class="fa-brands fa-whatsapp"></i> Also send on WhatsApp</a></div></div>
        @endif
        @if ($errors->any())
          <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i><div>Please check the highlighted fields and try again.</div></div>
        @endif
        <input type="text" name="website" value="" style="display:none" tabindex="-1" autocomplete="off">
        <input type="hidden" name="source" value="{{ $source ?? request()->path() }}">
        <div class="field"><label>Your Name *</label><input type="text" name="name" value="{{ old('name') }}" required placeholder="Full name">@error('name')<span class="err">{{ $message }}</span>@enderror</div>
        <div class="field"><label>Phone *</label><input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="10-digit mobile" pattern="[0-9+ ]{10,15}">@error('phone')<span class="err">{{ $message }}</span>@enderror</div>
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">@error('email')<span class="err">{{ $message }}</span>@enderror</div>
        <div class="field"><label>Event Type</label>
          <select name="event_type">@foreach (lines(setting('event_types')) as $o)<option @selected(old('event_type', request('service')) === $o)>{{ $o }}</option>@endforeach</select></div>
        <div class="field"><label>Event Date</label><input type="date" name="event_date" value="{{ old('event_date') }}" min="{{ now()->toDateString() }}"></div>
        <div class="field"><label>City / Venue</label><input type="text" name="city" value="{{ old('city', request('city')) }}" placeholder="e.g. Jaipur"></div>
        <div class="field full"><label>Budget</label>
          <select name="budget">@foreach (lines(setting('budget_options')) as $o)<option @selected(old('budget') === $o)>{{ $o }}</option>@endforeach</select></div>
        <div class="field full"><label>Message</label><textarea name="message" id="fMsg" rows="3" placeholder="Tell us about your dream event...">{{ old('message', request('package') ? "I'm interested in the ".request('package').' package.' : '') }}</textarea></div>
        <button type="submit" class="btn btn-maroon"><i class="fa-solid fa-paper-plane"></i> Send Enquiry</button>
      </form>
    </div>
  </div>
</section>
