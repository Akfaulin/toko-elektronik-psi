@extends('layout')
@section('content')
<div style="max-width: 500px; margin: 40px auto;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 16px 16px 0 0; text-align: center; color: #fff;">
        <div style="font-size: 48px; margin-bottom: 12px;">📝</div>
        <h2 style="margin: 0; color: #fff; font-size: 28px;">Buat Akun Baru</h2>
        <p style="margin: 8px 0 0 0; opacity: 0.9; font-size: 14px;">Daftar untuk mulai menggunakan sistem</p>
    </div>
    
    <div style="background: #fff; padding: 32px; border-radius: 0 0 16px 16px; box-shadow: 0 8px 24px rgba(0,0,0,0.12);">
        <form method="post" action="/register">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #555; font-weight: 600; font-size: 14px;">
                    👤 Nama Lengkap
                </label>
                <input 
                    name="name" 
                    value="{{ old('name') }}" 
                    required
                    placeholder="Masukkan nama lengkap"
                    style="padding: 14px; border: 2px solid #e0e0e0; border-radius: 10px; width: 100%; font-size: 15px; transition: border-color 0.3s;"
                    onfocus="this.style.borderColor='#667eea'"
                    onblur="this.style.borderColor='#e0e0e0'"
                >
                @error('name')
                    <div class="alert alert-error" style="margin-top: 8px; padding: 8px; border-radius: 6px; background: #fee; border-left: 4px solid #dc3545; color: #721c24; font-size: 13px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #555; font-weight: 600; font-size: 14px;">
                    📧 Email
                </label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required
                    placeholder="Masukkan email Anda"
                    style="padding: 14px; border: 2px solid #e0e0e0; border-radius: 10px; width: 100%; font-size: 15px; transition: border-color 0.3s;"
                    onfocus="this.style.borderColor='#667eea'"
                    onblur="this.style.borderColor='#e0e0e0'"
                >
                @error('email')
                    <div class="alert alert-error" style="margin-top: 8px; padding: 8px; border-radius: 6px; background: #fee; border-left: 4px solid #dc3545; color: #721c24; font-size: 13px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #555; font-weight: 600; font-size: 14px;">
                    🔒 Password
                </label>
                <input 
                    type="password" 
                    name="password" 
                    required
                    placeholder="Minimal 6 karakter"
                    style="padding: 14px; border: 2px solid #e0e0e0; border-radius: 10px; width: 100%; font-size: 15px; transition: border-color 0.3s;"
                    onfocus="this.style.borderColor='#667eea'"
                    onblur="this.style.borderColor='#e0e0e0'"
                >
                @error('password')
                    <div class="alert alert-error" style="margin-top: 8px; padding: 8px; border-radius: 6px; background: #fee; border-left: 4px solid #dc3545; color: #721c24; font-size: 13px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; color: #555; font-weight: 600; font-size: 14px;">
                    👔 Peran
                </label>
                <select 
                    name="peran"
                    required
                    style="padding: 14px; border: 2px solid #e0e0e0; border-radius: 10px; width: 100%; font-size: 15px; transition: border-color 0.3s; background: #fff;"
                    onfocus="this.style.borderColor='#667eea'"
                    onblur="this.style.borderColor='#e0e0e0'"
                >
                    <option value="">-- Pilih Peran --</option>
                    <option value="kasir" {{ old('peran')==='kasir'?'selected':'' }}>💼 Kasir</option>
                    <option value="admin" {{ old('peran')==='admin'?'selected':'' }}>👑 Admin</option>
                </select>
                @error('peran')
                    <div class="alert alert-error" style="margin-top: 8px; padding: 8px; border-radius: 6px; background: #fee; border-left: 4px solid #dc3545; color: #721c24; font-size: 13px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            @if($errors->any() && !$errors->has('name') && !$errors->has('email') && !$errors->has('password') && !$errors->has('peran'))
            <div class="alert alert-error" style="margin-bottom: 20px; padding: 12px; border-radius: 8px; background: #fee; border-left: 4px solid #dc3545; color: #721c24;">
                <strong>⚠️</strong> {{ $errors->first() }}
            </div>
            @endif
            
            <button 
                class="btn" 
                type="submit"
                style="width: 100%; padding: 14px; font-size: 16px; font-weight: 600; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: #fff; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.4)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'"
            >
                ✅ Daftar
            </button>
        </form>
        
        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e0e0e0; text-align: center;">
            <p style="color: #666; font-size: 14px; margin-bottom: 12px;">Sudah punya akun?</p>
            <a 
                href="{{ route('login') }}" 
                class="btn btn-secondary"
                style="display: block; width: 100%; padding: 12px; text-align: center; text-decoration: none; border-radius: 10px; background: #f8f9fa; color: #667eea; border: 2px solid #667eea; font-weight: 600; transition: all 0.3s;"
                onmouseover="this.style.background='#667eea'; this.style.color='#fff'"
                onmouseout="this.style.background='#f8f9fa'; this.style.color='#667eea'"
            >
                🔙 Kembali ke Login
            </a>
        </div>
    </div>
</div>
@endsection
