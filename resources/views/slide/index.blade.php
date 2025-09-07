
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-100 to-gray-200 p-4 md:p-8 min-h-screen">
    <div class="max-w-6xl mx-auto">
        <!-- Carousel Container -->
        <div id="carousel" class="relative w-full h-64 md:h-96 lg:h-[500px] rounded-2xl shadow-2xl overflow-hidden group bg-white">
            
            <!-- Progress Bar -->
            <div class="absolute top-0 left-0 h-1 bg-gradient-to-r from-blue-500 to-purple-500 z-50 progress-bar"></div>
            
            <!-- Carousel Track -->
            <div class="carousel-track flex h-full w-full" style="transform: translateX(0%);" id="track">
                
                <!-- Slide 1 -->
                <div class="flex-shrink-0 w-full h-full relative">
                    <img src="slides/slide1.jpg" 
                         alt="Business Meeting" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Slide Content Overlay -->
                    <div class="absolute bottom-6 left-6 text-white z-20">
                        <h3 class="text-2xl md:text-3xl font-bold mb-2 drop-shadow-lg">Business Excellence</h3>
                        <p class="text-sm md:text-base opacity-90 drop-shadow">Driving innovation in modern business solutions</p>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="flex-shrink-0 w-full h-full relative">
                    <img src="slides/slide2.jpg" 
                         alt="Financial Growth" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Slide Content Overlay -->
                    <div class="absolute bottom-6 left-6 text-white z-20">
                        <h3 class="text-2xl md:text-3xl font-bold mb-2 drop-shadow-lg">Financial Growth</h3>
                        <p class="text-sm md:text-base opacity-90 drop-shadow">Empowering wealth creation and stability</p>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="flex-shrink-0 w-full h-full relative">
                    <img src="slides/slide3.jpg" 
                         alt="Team Collaboration" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Slide Content Overlay -->
                    <div class="absolute bottom-6 left-6 text-white z-20">
                        <h3 class="text-2xl md:text-3xl font-bold mb-2 drop-shadow-lg">Team Collaboration</h3>
                        <p class="text-sm md:text-base opacity-90 drop-shadow">Building stronger teams through synergy</p>
                    </div>
                </div>
                
                <!-- Slide 4 -->
                <div class="flex-shrink-0 w-full h-full relative">
                    <img src="slides/slide3.jpg" 
                         alt="Digital Innovation" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Slide Content Overlay -->
                    <div class="absolute bottom-6 left-6 text-white z-20">
                        <h3 class="text-2xl md:text-3xl font-bold mb-2 drop-shadow-lg">Digital Innovation</h3>
                        <p class="text-sm md:text-base opacity-90 drop-shadow">Transforming the future with technology</p>
                    </div>
                </div>
                
                <!-- Slide 5 -->
                <div class="flex-shrink-0 w-full h-full relative">
                    <img src="slides/slide5.jpg" 
                         alt="Global Impact" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Slide Content Overlay -->
                    <div class="absolute bottom-6 left-6 text-white z-20">
                        <h3 class="text-2xl md:text-3xl font-bold mb-2 drop-shadow-lg">Global Impact</h3>
                        <p class="text-sm md:text-base opacity-90 drop-shadow">Creating sustainable solutions worldwide</p>
                    </div>
                </div>
            
            </div>

            <!-- Navigation Controls -->
            <!-- Previous Button -->
            <button id="prevBtn" class="absolute left-4 top-1/2 -translate-y-1/2 z-40 opacity-0 group-hover:opacity-100 transition-all duration-300 hover:scale-110 hover:-translate-x-1 focus:outline-none">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center hover:bg-white/30 transition-all duration-300 shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </div>
            </button>

            <!-- Next Button -->
            <button id="nextBtn" class="absolute right-4 top-1/2 -translate-y-1/2 z-40 opacity-0 group-hover:opacity-100 transition-all duration-300 hover:scale-110 hover:translate-x-1 focus:outline-none">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center hover:bg-white/30 transition-all duration-300 shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </button>

            <!-- Indicators -->
            <div class="absolute bottom-6 left-0 right-0 flex justify-center z-40">
                <div class="bg-black/20 backdrop-blur-md rounded-full px-4 py-2 border border-white/20">
                    <div class="flex space-x-3" id="indicators">
                        <button class="w-2.5 h-2.5 rounded-full bg-white/50 hover:bg-white/80 transition-all duration-300 hover:scale-110 indicator-active" data-slide="0"></button>
                        <button class="w-2.5 h-2.5 rounded-full bg-white/50 hover:bg-white/80 transition-all duration-300 hover:scale-110" data-slide="1"></button>
                        <button class="w-2.5 h-2.5 rounded-full bg-white/50 hover:bg-white/80 transition-all duration-300 hover:scale-110" data-slide="2"></button>
                        <button class="w-2.5 h-2.5 rounded-full bg-white/50 hover:bg-white/80 transition-all duration-300 hover:scale-110" data-slide="3"></button>
                        <button class="w-2.5 h-2.5 rounded-full bg-white/50 hover:bg-white/80 transition-all duration-300 hover:scale-110" data-slide="4"></button>
                    </div>
                </div>
            </div>

            <!-- Auto-play pause/play button -->
            <button id="playPauseBtn" class="absolute top-4 right-4 z-40 opacity-70 hover:opacity-100 transition-opacity duration-300">
                <div class="w-10 h-10 bg-black/30 backdrop-blur-md rounded-full flex items-center justify-center hover:bg-black/50 transition-all duration-300">
                    <svg id="playIcon" class="w-5 h-5 text-white hidden" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    <svg id="pauseIcon" class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                    </svg>
                </div>
            </button>
        </div>
    </div>

    <script>
        class TailwindCarousel {
            constructor() {
                this.currentIndex = 0;
                this.totalSlides = 5;
                this.isPlaying = true;
                this.interval = null;
                this.progressInterval = null;
                this.autoSlideDelay = 5000;
                this.progressWidth = 0;
                
                this.track = document.getElementById('track');
                this.indicators = document.querySelectorAll('#indicators button');
                this.prevBtn = document.getElementById('prevBtn');
                this.nextBtn = document.getElementById('nextBtn');
                this.playPauseBtn = document.getElementById('playPauseBtn');
                this.playIcon = document.getElementById('playIcon');
                this.pauseIcon = document.getElementById('pauseIcon');
                this.progressBar = document.querySelector('.progress-bar');
                this.carousel = document.getElementById('carousel');
                
                this.init();
            }
            
            init() {
                this.setupEventListeners();
                this.startAutoSlide();
                this.updateUI();
            }
            
            setupEventListeners() {
                // Navigation buttons
                this.prevBtn.addEventListener('click', () => {
                    this.previousSlide();
                    this.resetAutoSlide();
                });
                
                this.nextBtn.addEventListener('click', () => {
                    this.nextSlide();
                    this.resetAutoSlide();
                });
                
                // Indicators
                this.indicators.forEach((indicator, index) => {
                    indicator.addEventListener('click', () => {
                        this.goToSlide(index);
                        this.resetAutoSlide();
                    });
                });
                
                // Play/Pause button
                this.playPauseBtn.addEventListener('click', () => {
                    this.toggleAutoSlide();
                });
                
                // Hover pause/resume
                this.carousel.addEventListener('mouseenter', () => {
                    this.pauseAutoSlide();
                });
                
                this.carousel.addEventListener('mouseleave', () => {
                    if (this.isPlaying) {
                        this.startAutoSlide();
                    }
                });
                
                // Touch/Swipe support
                this.setupTouchEvents();
                
                // Keyboard navigation
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') {
                        this.previousSlide();
                        this.resetAutoSlide();
                    }
                    if (e.key === 'ArrowRight') {
                        this.nextSlide();
                        this.resetAutoSlide();
                    }
                    if (e.key === ' ') {
                        e.preventDefault();
                        this.toggleAutoSlide();
                    }
                });
            }
            
            setupTouchEvents() {
                let startX = 0;
                let isDragging = false;
                
                this.carousel.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                    isDragging = true;
                    this.pauseAutoSlide();
                });
                
                this.carousel.addEventListener('touchmove', (e) => {
                    if (!isDragging) return;
                    e.preventDefault();
                });
                
                this.carousel.addEventListener('touchend', (e) => {
                    if (!isDragging) return;
                    isDragging = false;
                    
                    const endX = e.changedTouches[0].clientX;
                    const diff = startX - endX;
                    
                    if (Math.abs(diff) > 50) {
                        if (diff > 0) {
                            this.nextSlide();
                        } else {
                            this.previousSlide();
                        }
                        this.resetAutoSlide();
                    } else if (this.isPlaying) {
                        this.startAutoSlide();
                    }
                });
            }
            
            goToSlide(index) {
                this.currentIndex = index;
                const translateX = -index * 100;
                this.track.style.transform = `translateX(${translateX}%)`;
                this.updateUI();
            }
            
            nextSlide() {
                this.currentIndex = (this.currentIndex + 1) % this.totalSlides;
                this.goToSlide(this.currentIndex);
            }
            
            previousSlide() {
                this.currentIndex = (this.currentIndex - 1 + this.totalSlides) % this.totalSlides;
                this.goToSlide(this.currentIndex);
            }
            
            updateUI() {
                // Update indicators
                this.indicators.forEach((indicator, index) => {
                    if (index === this.currentIndex) {
                        indicator.classList.add('indicator-active');
                    } else {
                        indicator.classList.remove('indicator-active');
                    }
                });
            }
            
            startAutoSlide() {
                if (this.interval) return;
                
                this.startProgress();
                this.interval = setInterval(() => {
                    this.nextSlide();
                }, this.autoSlideDelay);
            }
            
            pauseAutoSlide() {
                if (this.interval) {
                    clearInterval(this.interval);
                    this.interval = null;
                }
                if (this.progressInterval) {
                    clearInterval(this.progressInterval);
                    this.progressInterval = null;
                }
                this.progressBar.style.setProperty('--progress-width', '0%');
            }
            
            toggleAutoSlide() {
                if (this.isPlaying) {
                    this.isPlaying = false;
                    this.pauseAutoSlide();
                    this.playIcon.classList.remove('hidden');
                    this.pauseIcon.classList.add('hidden');
                } else {
                    this.isPlaying = true;
                    this.startAutoSlide();
                    this.playIcon.classList.add('hidden');
                    this.pauseIcon.classList.remove('hidden');
                }
            }
            
            resetAutoSlide() {
                this.pauseAutoSlide();
                if (this.isPlaying) {
                    setTimeout(() => {
                        this.startAutoSlide();
                    }, 1000);
                }
            }
            
            startProgress() {
                this.progressWidth = 0;
                this.progressBar.style.setProperty('--progress-width', '0%');
                
                this.progressInterval = setInterval(() => {
                    this.progressWidth += (100 / (this.autoSlideDelay / 50));
                    this.progressBar.style.setProperty('--progress-width', `${this.progressWidth}%`);
                    
                    if (this.progressWidth >= 100) {
                        this.progressWidth = 0;
                    }
                }, 50);
            }
        }
        
        // Initialize carousel
        document.addEventListener('DOMContentLoaded', () => {
            new TailwindCarousel();
        });
    </script>
