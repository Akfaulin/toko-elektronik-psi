@extends('layout')
@section('content')
<div style="max-width: 480px; margin: 60px auto;">
    <div style="background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%); padding: 36px; border-radius: 18px 18px 0 0; text-align: center; color: #fff;">
        <div style="font-size: 48px; margin-bottom: 12px;">⚡</div>
        <h2 style="margin: 0; color: #fff; font-size: 28px;">Selamat Datang</h2>
        <p style="margin: 8px 0 0 0; opacity: 0.9; font-size: 14px;">Masuk ke akun Anda</p>
    </div>

    <div style="background: #fff; padding: 40px 32px 56px; border-radius: 0 0 18px 18px; box-shadow: 0 10px 28px rgba(25,35,56,0.12); border: 1px solid var(--lavender); min-height: 320px;">
        <form method="post" action="/login">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #555; font-weight: 600; font-size: 14px;">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="Masukkan email Anda"
                    style="padding: 14px; border: 2px solid #e0e0e0; border-radius: 10px; width: 100%; font-size: 15px; transition: border-color 0.3s, box-shadow 0.3s;"
                    onfocus="this.style.borderColor='var(--jordy)'; this.style.boxShadow='0 0 0 4px rgba(143,179,226,0.25)'"
                    onblur="this.style.borderColor='#e0e0e0'">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; color: #555; font-weight: 600; font-size: 14px;">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    placeholder="Masukkan password Anda"
                    style="padding: 14px; border: 2px solid #e0e0e0; border-radius: 10px; width: 100%; font-size: 15px; transition: border-color 0.3s, box-shadow 0.3s;"
                    onfocus="this.style.borderColor='var(--jordy)'; this.style.boxShadow='0 0 0 4px rgba(143,179,226,0.25)'"
                    onblur="this.style.borderColor='#e0e0e0'">
            </div>

            @if($errors->any())
            <div class="alert alert-error" style="margin-bottom: 20px; padding: 12px; border-radius: 8px; background: #fee; border-left: 4px solid #dc3545; color: #721c24;">
                {{ $errors->first() }}
            </div>
            @endif

            <button
                class="btn"
                type="submit"
                style="width: 100%; padding: 14px; font-size: 16px; font-weight: 600; border-radius: 10px; background: linear-gradient(135deg, var(--yin) 0%, var(--jordy) 100%); border: none; color: #fff; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; margin-top: 20px;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(49,72,122,0.35)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                Masuk
            </button>
        </form>


    </div>
</div>
@endsection