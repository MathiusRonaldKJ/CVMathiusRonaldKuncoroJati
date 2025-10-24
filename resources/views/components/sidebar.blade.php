@props(['name', 'title', 'email', 'phone', 'address', 'photo'])

<div class="sidebar-wrapper">
    <!-- Profile Photo Section -->
    <div class="profile-container text-center mb-4">
        <div class="profile-frame">
            <img src="{{ asset($photo) }}" 
                 alt="Mathius Ronald Kuncoro Jati" 
                 class="profile-image"
                 onerror="this.src='https://via.placeholder.com/200x200/4361ee/ffffff?text=MR'">
        </div>
        <div class="profile-overlay"></div>
    </div>
    
    <!-- Personal Info -->
    <div class="personal-info text-center">
        <h1 class="profile-name">{{ $name }}</h1>
        <p class="profile-title">{{ $title }}</p>
    </div>    
    <!-- Contact Information -->
    <div class="contact-section">
        <x-contact-item 
            icon="fas fa-envelope"
            label="Email"
            value="mathiusjati19@gmail.com"
            link="mailto:mathiusjati19@gmail.com"
        />
        
        <x-contact-item 
            icon="fas fa-phone"
            label="Telepon"
            value="081227682833"
            link="tel:081227682833"
        />
        
        <x-contact-item 
            icon="fas fa-map-marker-alt"
            label="Alamat"
            value="Jl. Persandian, Purwoharjo, Samigaluh, Kulon Progo, DIY"
        />
    </div>

    <!-- Social Media -->
    <div class="social-section">
        <h3 class="section-title">Sosial Media</h3>
        <x-social-media 
            platform="Instagram"
            icon="fab fa-instagram"
            username="@mronald_kj"
            link="https://instagram.com/mronald_kj"
            color="instagram"
        />
        
        <x-social-media 
            platform="Facebook"
            icon="fab fa-facebook"
            username="@mathus ronald"
            link="https://facebook.com/mathusronald"
            color="facebook"
        />
    </div>

    <!-- Technical Skills -->
    <div class="skills-section">
        <h3 class="section-title">Kemampuan Teknis</h3>
        @php
            $skills = [
                ['name' => 'Microsoft Word', 'level' => 85],
                ['name' => 'Microsoft Excel', 'level' => 80],
                ['name' => 'CorelDraw', 'level' => 75],
                ['name' => 'Java Programming', 'level' => 70],
                ['name' => 'PHP', 'level' => 65],
                ['name' => 'HTML/CSS', 'level' => 80],
            ];
        @endphp
        
        @foreach($skills as $skill)
            <x-skill-bar 
                :name="$skill['name']" 
                :level="$skill['level']"
            />
        @endforeach
    </div>

    <!-- Languages -->
    <div class="languages-section">
        <h3 class="section-title">Bahasa</h3>
        <x-language-item name="Indonesia" level="Native" level-number="100" />
        <x-language-item name="English" level="Menengah" level-number="70" />
        <x-language-item name="Javanese" level="Native" level-number="100" />
    </div>
</div>