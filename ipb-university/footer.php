<style type="text/css">
.footer {
    background-color: rgba(44, 71, 52, 0.9);
    color: rgba(255, 255, 255, 0.85);
    padding: 40px 0 20px;
    margin-top: 40px;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
}

.footer-container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: auto;
    gap: 30px;
}

.footer-col h3,
.footer-col h4 {
    margin-bottom: 15px;
    font-weight: bold;
    color: rgba(255, 255, 255, 0.85);

}

.footer-col p,
.footer-col i{
    color: rgba(255, 255, 255, 0.85);
}

.footer-col ul {
    list-style: none;
    padding: 0;
}

.footer-col ul li {
    margin-bottom: 10px;
}

.footer-col ul li a {
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

.footer-col ul li a:hover {
    color: #b6ffd0;
    padding-left: 5px;
}

.footer-col i {
    margin-right: 8px;
}

.footer-col p i {
    margin-right: 6px;
}

.socials a {
    color: white;
    font-size: 22px;
    margin-right: 15px;
    transition: 0.3s;
}

.socials a:hover {
    color: #b6ffd0;
}

.footer-bottom {
    text-align: center;
    margin-top: 25px;
    font-size: 14px;
    opacity: 0.85;
    padding-top: 10px;
    border-top: 1px solid rgba(255,255,255,0.3);
}

.map-container {
    width: 100%;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}


@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        text-align: center;
    }
    .socials a {
        margin: 0 10px;
    }
}


</style>

<footer class="footer">
    <div class="footer-container">

        <!-- Kolom 1 -->
        <div class="footer-col">
            <h3><i class="fa-solid fa-seedling"></i> IPB University</h3>
            <p>Program Studi Ilmu & Teknologi Benih (Pascasarjana)</p>
            <p style="margin-top:10px; opacity:0.8;">
                <i>"Menyemai ilmu, menumbuhkan inovasi."</i>
            </p>
        </div>

        <!-- Kolom 2 -->
        <div class="footer-col">
            <h4><i class="fa-solid fa-map-location-dot"></i> Lokasi</h4>

            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.1162130997004!2d106.72292857414578!3d-6.561207864082676!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c9e7ccf9c241%3A0x4da7c3de342a2e85!2sIPB%20University%20Dramaga%20Campus!5e0!3m2!1sen!2sid!4v1700000000000" 
                    width="100%" 
                    height="200" 
                    style="border:0; border-radius:10px;" 
                    allowfullscreen="" 
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <p style="margin-top:10px;">
                <i class="fa-solid fa-location-dot"></i>  
                Kampus IPB Dramaga, Bogor
            </p>
        </div>


        <!-- Kolom 3 -->
        <div class="footer-col">
            <h4><i class="fa-solid fa-phone"></i> Kontak</h4>
            <p><i class="fa-solid fa-envelope"></i> benih@ipb.ac.id</p>
            <p><i class="fa-solid fa-phone-volume"></i> (021) 1234 5678</p>
            <p><i class="fa-solid fa-location-dot"></i> Kampus IPB Dramaga, Bogor</p>

            <div class="socials">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © 2025 Program Studi Ilmu & Teknologi Benih – IPB University
    </div>
</footer>

