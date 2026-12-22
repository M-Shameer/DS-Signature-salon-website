@extends('layouts.admin')
@section('title','Salon settings')
@section('content')
<h2>Salon settings</h2><p>These values are shared with the customer website after integration.</p><form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
<section class="card card-body mb-3"><h4>Business details</h4><div class="row g-3">
<div class="col-md-6"><label for="salon_name" class="form-label">Salon name</label><input class="form-control" type="text" id="salon_name" name="salon_name" value="{{ old('salon_name', $settings['salon_name']) }}"></div>
<div class="col-md-6"><label for="tagline" class="form-label">Tagline</label><input class="form-control" type="text" id="tagline" name="tagline" value="{{ old('tagline', $settings['tagline']) }}"></div>
<div class="col-md-6"><label for="salon_email" class="form-label">Salon email</label><input class="form-control" type="email" id="salon_email" name="salon_email" value="{{ old('salon_email', $settings['salon_email']) }}"></div>
<div class="col-md-6"><label for="salon_phone" class="form-label">Salon phone</label><input class="form-control" type="text" id="salon_phone" name="salon_phone" value="{{ old('salon_phone', $settings['salon_phone']) }}"></div>
<div class="col-md-6"><label for="salon_address" class="form-label">Salon address</label><input class="form-control" type="text" id="salon_address" name="salon_address" value="{{ old('salon_address', $settings['salon_address']) }}"></div>
<div class="col-md-6"><label for="street_address" class="form-label">Street address</label><input class="form-control" type="text" id="street_address" name="street_address" value="{{ old('street_address', $settings['street_address']) }}"></div>
<div class="col-md-6"><label for="suburb" class="form-label">Suburb</label><input class="form-control" type="text" id="suburb" name="suburb" value="{{ old('suburb', $settings['suburb']) }}"></div>
<div class="col-md-6"><label for="city" class="form-label">City</label><input class="form-control" type="text" id="city" name="city" value="{{ old('city', $settings['city']) }}"></div>
<div class="col-md-6"><label for="postcode" class="form-label">Postcode</label><input class="form-control" type="text" id="postcode" name="postcode" value="{{ old('postcode', $settings['postcode']) }}"></div>
<div class="col-12"><label for="map_url" class="form-label">Google Maps embed link</label><input class="form-control" type="url" id="map_url" name="map_url" value="{{ old('map_url', $settings['map_url']) }}"><div class="form-text">Must start with https://www.google.com/maps</div></div>
<div class="col-md-6"><label for="latitude" class="form-label">Latitude</label><input class="form-control" type="text" id="latitude" name="latitude" value="{{ old('latitude', $settings['latitude']) }}"></div>
<div class="col-md-6"><label for="longitude" class="form-label">Longitude</label><input class="form-control" type="text" id="longitude" name="longitude" value="{{ old('longitude', $settings['longitude']) }}"></div>
</div></section>
<section class="card card-body mb-3"><h4>Social links</h4><div class="row g-3">
<div class="col-md-6"><label for="whatsapp_url" class="form-label">Whatsapp url</label><input class="form-control" type="url" id="whatsapp_url" name="whatsapp_url" value="{{ old('whatsapp_url', $settings['whatsapp_url']) }}"></div>
<div class="col-md-6"><label for="instagram_url" class="form-label">Instagram url</label><input class="form-control" type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}"></div>
<div class="col-md-6"><label for="tiktok_url" class="form-label">Tiktok url</label><input class="form-control" type="url" id="tiktok_url" name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url']) }}"></div>
<div class="col-md-6"><label for="facebook_url" class="form-label">Facebook url</label><input class="form-control" type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}"></div>
<div class="col-md-6"><label for="directions_url" class="form-label">Directions url</label><input class="form-control" type="url" id="directions_url" name="directions_url" value="{{ old('directions_url', $settings['directions_url']) }}"></div>
</div></section>
<section class="card card-body mb-3"><h4>Booking settings</h4><div class="row g-3">
<div class="col-md-6"><label for="currency" class="form-label">Currency</label><input class="form-control" type="text" id="currency" name="currency" value="{{ old('currency', $settings['currency']) }}" readonly></div>
<div class="col-md-6"><label for="gst_rate" class="form-label">Gst rate</label><input class="form-control" type="number" id="gst_rate" name="gst_rate" value="{{ old('gst_rate', $settings['gst_rate']) }}" step="0.01"></div>
<div class="col-md-6"><label for="timezone" class="form-label">Timezone</label><input class="form-control" type="text" id="timezone" name="timezone" value="{{ old('timezone', $settings['timezone']) }}" readonly></div>
<div class="col-md-6"><label for="slot_interval" class="form-label">Slot interval</label><input class="form-control" type="number" id="slot_interval" name="slot_interval" value="{{ old('slot_interval', $settings['slot_interval']) }}"></div>
<div class="col-md-6"><label for="max_days_ahead" class="form-label">Max days ahead</label><input class="form-control" type="number" id="max_days_ahead" name="max_days_ahead" value="{{ old('max_days_ahead', $settings['max_days_ahead']) }}"></div>
<div class="col-md-6"><label for="minimum_notice_hours" class="form-label">Minimum notice hours</label><input class="form-control" type="number" id="minimum_notice_hours" name="minimum_notice_hours" value="{{ old('minimum_notice_hours', $settings['minimum_notice_hours']) }}"></div>
<div class="col-md-6"><label for="cancellation_notice_hours" class="form-label">Cancellation notice hours</label><input class="form-control" type="number" id="cancellation_notice_hours" name="cancellation_notice_hours" value="{{ old('cancellation_notice_hours', $settings['cancellation_notice_hours']) }}"></div>
<div class="col-md-6"><label for="auto_confirm" class="form-label">Auto confirm</label><select class="form-select" id="auto_confirm" name="auto_confirm"><option value="0" @selected(old('auto_confirm', $settings['auto_confirm'])==0)>No</option><option value="1" @selected(old('auto_confirm', $settings['auto_confirm'])==1)>Yes</option></select></div>
</div></section>
<section class="card card-body mb-3"><h4>Website content</h4><div class="row g-3">
<div class="col-md-6"><label for="hero_title" class="form-label">Hero title</label><input class="form-control" type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}"></div>
<div class="col-md-6"><label for="hero_text" class="form-label">Hero text</label><textarea class="form-control" id="hero_text" name="hero_text" rows="4">{{ old('hero_text', $settings['hero_text']) }}</textarea></div>
<div class="col-md-6"><label for="slogan" class="form-label">Slogan</label><input class="form-control" type="text" id="slogan" name="slogan" maxlength="255" value="{{ old('slogan', $settings['slogan']) }}"></div>
<div class="col-md-6"><label for="walk_ins_note" class="form-label">Walk-ins note</label><input class="form-control" type="text" id="walk_ins_note" name="walk_ins_note" maxlength="255" value="{{ old('walk_ins_note', $settings['walk_ins_note']) }}"></div>
<div class="col-md-6"><label for="about_text" class="form-label">About text</label><textarea class="form-control" id="about_text" name="about_text" rows="4">{{ old('about_text', $settings['about_text']) }}</textarea></div>
<div class="col-md-6"><label for="booking_policy" class="form-label">Booking policy</label><textarea class="form-control" id="booking_policy" name="booking_policy" rows="4">{{ old('booking_policy', $settings['booking_policy']) }}</textarea></div>
<div class="col-md-6"><label for="cancellation_policy" class="form-label">Cancellation policy</label><textarea class="form-control" id="cancellation_policy" name="cancellation_policy" rows="4">{{ old('cancellation_policy', $settings['cancellation_policy']) }}</textarea></div>
<div class="col-md-6"><label for="privacy_policy" class="form-label">Privacy policy</label><textarea class="form-control" id="privacy_policy" name="privacy_policy" rows="4">{{ old('privacy_policy', $settings['privacy_policy']) }}</textarea></div>
<div class="col-md-6"><label for="logo" class="form-label">Logo</label>@if($settings['logo'])<img class="admin-thumb d-block mb-2" src="{{ asset('storage/'.$settings['logo']) }}" alt="Logo">@endif<input class="form-control" type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp"></div>
<div class="col-md-6"><label for="logo_badge" class="form-label">Logo badge</label>@if($settings['logo_badge'])<img class="admin-thumb d-block mb-2" src="{{ asset('storage/'.$settings['logo_badge']) }}" alt="Logo badge">@endif<input class="form-control" type="file" id="logo_badge" name="logo_badge" accept="image/jpeg,image/png,image/webp"></div>
<div class="col-md-6"><label for="hero_image" class="form-label">Hero image</label>@if($settings['hero_image'])<img class="admin-thumb d-block mb-2" src="{{ asset('storage/'.$settings['hero_image']) }}" alt="Hero image">@endif<input class="form-control" type="file" id="hero_image" name="hero_image" accept="image/jpeg,image/png,image/webp"></div>
<div class="col-md-6"><label for="about_image" class="form-label">About image</label>@if($settings['about_image'])<img class="admin-thumb d-block mb-2" src="{{ asset('storage/'.$settings['about_image']) }}" alt="About image">@endif<input class="form-control" type="file" id="about_image" name="about_image" accept="image/jpeg,image/png,image/webp"></div>
</div></section>
<button class="btn btn-primary">Save settings</button></form>
@endsection
