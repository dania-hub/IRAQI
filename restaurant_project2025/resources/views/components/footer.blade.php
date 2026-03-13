<footer class="mt-auto" style="background: #0f1218; color: #e0e0e0; font-family: 'Tajawal', sans-serif; padding: 60px 0 30px; border-top: 4px solid var(--primary-gold);">
    <div class="container">
        <div class="row gy-5 text-center text-md-start">
            <!-- الشعار والوصف -->
            <div class="col-lg-4 col-md-6">
                <h4 class="fw-bold mb-4 d-flex justify-content-center justify-content-md-start align-items-center" style="color: var(--primary-gold);">
                    <img src="{{ asset('images/22.svg') }}" alt="Logo" style="width: 45px; margin-left: 15px;" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3170/3170733.png'">
                    مذاق الرافدين
                </h4>
                <p style="font-size: 15px; line-height: 1.9; opacity: 0.8;">
                    نقدم لكم أشهى الأطباق الشرقية والغربية بإتقان منذ 2003. أجواءنا عائلية خدمتنا راقية وطعمنا لا ينسى. اكتشفوا المذاق الحقيقي.
                </p>
            </div>

            <!-- روابط سريعة -->
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-4" style="color: #fff;"> روابط سريعة</h5>
                <ul class="list-unstyled d-flex flex-column align-items-center align-items-md-start" style="gap: 12px;">
                    <li><a href="/menu" class="text-decoration-none" style="color: #e0e0e0; transition: color 0.3s;" onmouseover="this.style.color='#c5a059'" onmouseout="this.style.color='#e0e0e0'"> القائمة الرئيسية</a></li>
                    <li><a href="/reservation" class="text-decoration-none" style="color: #e0e0e0; transition: color 0.3s;" onmouseover="this.style.color='#c5a059'" onmouseout="this.style.color='#e0e0e0'"> احجز الآن</a></li>
                    <li><a href="/contact" class="text-decoration-none" style="color: #e0e0e0; transition: color 0.3s;" onmouseover="this.style.color='#c5a059'" onmouseout="this.style.color='#e0e0e0'"> تواصل معنا</a></li>
                </ul>
            </div>

            <!-- معلومات الاتصال -->
            <div class="col-lg-4 col-md-12">
                <h5 class="fw-bold mb-4" style="color: #fff;"> معلومات الاتصال</h5>
                <p class="mb-2"><i class="fas fa-map-marker-alt me-2" style="color: var(--primary-gold); width: 25px;"></i> شارع النصر أمام مصحة السلام</p>
                <p class="mb-2"><i class="fas fa-phone-alt me-2" style="color: var(--primary-gold); width: 25px;"></i> 0912345678</p>
                <p class="mb-4"><i class="fas fa-envelope me-2" style="color: var(--primary-gold); width: 25px;"></i> info@luxury-restaurant.com</p>
                
                <div class="d-flex justify-content-center justify-content-md-start gap-3">
                    <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); color: var(--primary-gold); transition: all 0.3s;" onmouseover="this.style.background='var(--primary-gold)'; this.style.color='#0f1218'" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.color='var(--primary-gold)'"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); color: var(--primary-gold); transition: all 0.3s;" onmouseover="this.style.background='var(--primary-gold)'; this.style.color='#0f1218'" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.color='var(--primary-gold)'"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); color: var(--primary-gold); transition: all 0.3s;" onmouseover="this.style.background='var(--primary-gold)'; this.style.color='#0f1218'" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.color='var(--primary-gold)'"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>

        <hr class="mt-5" style="border-color: rgba(255,255,255,0.1);">
        <div class="text-center small" style="color: rgba(255,255,255,0.5); font-size: 14px;">
            جميع الحقوق محفوظة &copy; {{ date('Y') }} لمطعم مذاق الرافدين الرفيع.
        </div>
    </div>
</footer>
