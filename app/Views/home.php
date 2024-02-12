<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center py-20">
        <div class="max-w-4xl mx-auto">
            <!-- Logo -->
            <div class="mb-8">
                <div class="inline-flex items-center gap-4 mb-6">
                    <div class="feature-icon">
                        <svg class="icon-lg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h1 class="text-5xl font-bold text-gray-900">Aurila.io</h1>
                </div>
                <p class="text-xl mb-8 text-gray-800">
                    AI-Powered Content Creation Platform for Modern Startups
                </p>
            </div>

            <!-- Hero Content -->
            <h2 class="text-4xl md:text-6xl font-bold mb-6 text-gray-900">
                Create, Optimize & Publish
                <span class="block text-gray-900">SEO-Ready Content</span>
                with AI
            </h2>

            <p class="text-xl md:text-2xl mb-12 max-w-3xl mx-auto text-gray-800">
                Transform your content strategy with our AI-powered platform. Generate high-quality articles,
                optimize for SEO, and publish across multiple platforms - all in one place.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col md:flex-row gap-4 justify-center items-center mb-16">
                <a href="<?= View::url('/auth/register') ?>" class="btn btn-primary btn-lg">
                    Start Free Trial
                    <svg class="icon ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="#features" class="btn btn-secondary btn-lg">
                    Learn More
                </a>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="stats-number">10K+</div>
                    <div class="stats-label">Articles Generated</div>
                </div>
                <div class="text-center">
                    <div class="stats-number">500+</div>
                    <div class="stats-label">Happy Customers</div>
                </div>
                <div class="text-center">
                    <div class="stats-number">95%</div>
                    <div class="stats-label">SEO Score Average</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <svg class="icon text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
        </svg>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-20 bg-white">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4 text-gray-900">Powerful Features for Content Creators</h2>
            <p class="text-xl max-w-3xl mx-auto text-gray-800">
                Everything you need to create, optimize, and publish high-quality content that ranks and converts.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($features as $feature): ?>
                <div class="feature-card card-hover">
                    <div class="text-center">
                        <div class="feature-icon mx-auto">
                            <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <?= $feature['icon'] ?>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4"><?= htmlspecialchars($feature['title']) ?></h3>
                        <p class="text-gray-700"><?= htmlspecialchars($feature['description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-20 bg-gray-50">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
            <p class="text-xl text-gray-700 max-w-3xl mx-auto">
                Get from idea to published content in just a few simple steps.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
            <div class="feature-card text-center group">
                <div
                    class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 text-white rounded-2xl flex items-center justify-center text-2xl font-bold mb-6 mx-auto shadow-xl group-hover:scale-110 transition-transform duration-300">
                    1
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Enter Your Topic</h3>
                <p class="text-gray-700 leading-relaxed">Simply describe what you want to write about and set your
                    preferences.</p>
            </div>

            <div class="feature-card text-center group">
                <div
                    class="w-20 h-20 bg-gradient-to-br from-green-500 to-teal-600 text-white rounded-2xl flex items-center justify-center text-2xl font-bold mb-6 mx-auto shadow-xl group-hover:scale-110 transition-transform duration-300">
                    2
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">AI Generates Content</h3>
                <p class="text-gray-700 leading-relaxed">Our AI creates high-quality, SEO-optimized content tailored to
                    your needs.</p>
            </div>

            <div class="feature-card text-center group">
                <div
                    class="w-20 h-20 bg-gradient-to-br from-orange-500 to-red-600 text-white rounded-2xl flex items-center justify-center text-2xl font-bold mb-6 mx-auto shadow-xl group-hover:scale-110 transition-transform duration-300">
                    3
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Review & Edit</h3>
                <p class="text-gray-700 leading-relaxed">Fine-tune your content with our intuitive editor and SEO
                    scoring system.</p>
            </div>

            <div class="feature-card text-center group">
                <div
                    class="w-20 h-20 bg-gradient-to-br from-purple-500 to-pink-600 text-white rounded-2xl flex items-center justify-center text-2xl font-bold mb-6 mx-auto shadow-xl group-hover:scale-110 transition-transform duration-300">
                    4
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Publish Everywhere</h3>
                <p class="text-gray-700 leading-relaxed">Publish directly to WordPress, Ghost, or export to any
                    platform.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="py-20 bg-white">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Simple, Transparent Pricing</h2>
            <p class="text-xl text-gray-800 max-w-2xl mx-auto">
                Choose the plan that fits your content creation needs. All plans include our core AI features.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <?php foreach ($pricing as $plan): ?>
                <div class="card <?= $plan['featured'] ? 'border-2 border-gray-900 shadow-xl' : 'card-hover' ?> relative">
                    <?php if ($plan['featured']): ?>
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-gray-900 text-white px-4 py-2 rounded-full text-sm font-medium shadow-lg">Most
                                Popular</span>
                        </div>
                    <?php endif; ?>

                    <div class="p-8 text-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4"><?= htmlspecialchars($plan['name']) ?></h3>
                        <div class="mb-8">
                            <span class="text-4xl font-bold text-gray-900"><?= $plan['price'] ?></span>
                            <?php if ($plan['price'] !== 'Free'): ?>
                                <span class="text-gray-600">/month</span>
                            <?php endif; ?>
                        </div>

                        <ul class="space-y-4 mb-8 text-left">
                            <?php foreach ($plan['features'] as $feature): ?>
                                <li class="flex items-start gap-3">
                                    <svg class="icon-sm text-gray-900 mt-1 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-gray-700"><?= htmlspecialchars($feature) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="<?= View::url('/auth/register') ?>"
                            class="btn <?= $plan['featured'] ? 'btn-primary' : 'btn-secondary' ?> btn-md w-full">
                            Get Started
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-12">
            <p class="text-gray-800">
                All plans include a 14-day free trial. No credit card required.
                <a href="#" class="text-gray-900 hover:underline ml-2">View detailed comparison →</a>
            </p>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gray-50">
    <div class="container">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Loved by Content Creators</h2>
            <p class="text-xl text-gray-800 max-w-2xl mx-auto">
                See what our customers are saying about their experience with Aurila.io.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="card card-hover">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <svg class="icon-sm" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-6 italic leading-relaxed">
                        "Aurila.io has completely transformed our content workflow. We're now publishing 3x more content
                        with better SEO scores."
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-gray-200">
                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150&h=150&fit=crop&crop=face"
                                alt="Sarah Johnson" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Sarah Johnson</div>
                            <div class="text-sm text-gray-600">Marketing Director, TechStart</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-hover">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <svg class="icon-sm" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-6 italic leading-relaxed">
                        "The AI-generated content is surprisingly good. It saves us hours of research and writing time
                        every week."
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-gray-200">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face"
                                alt="Mike Chen" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Mike Chen</div>
                            <div class="text-sm text-gray-600">Founder, ContentPro</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-hover">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <svg class="icon-sm" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-6 italic leading-relaxed">
                        "The SEO optimization features are incredible. Our organic traffic has increased by 150% since
                        we started using Aurila.io."
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-gray-200">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150&h=150&fit=crop&crop=face"
                                alt="Emily Rodriguez" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Emily Rodriguez</div>
                            <div class="text-sm text-gray-600">SEO Manager, GrowthCo</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-blue-50 to-purple-50">
    <div class="container text-center">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Ready to Transform Your Content Strategy?</h2>
            <p class="text-xl text-gray-700 mb-10 leading-relaxed">
                Join thousands of content creators who are already using Aurila.io to create better content faster.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-8">
                <a href="<?= View::url('/auth/register') ?>"
                    class="btn btn-primary btn-lg inline-flex items-center shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                    Start Your Free Trial
                    <svg class="icon-sm ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="#" class="text-gray-700 hover:text-gray-900 font-semibold transition-colors text-lg">
                    Schedule a Demo →
                </a>
            </div>

            <div class="flex flex-wrap justify-center items-center gap-6 text-sm text-gray-600">
                <div class="flex items-center gap-2">
                    <svg class="icon-sm text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                    No credit card required
                </div>
                <div class="flex items-center gap-2">
                    <svg class="icon-sm text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                    14-day free trial
                </div>
                <div class="flex items-center gap-2">
                    <svg class="icon-sm text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                    Cancel anytime
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-black text-white py-20">
    <div class="container max-w-7xl mx-auto">
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 mb-16">
            <!-- Brand Section -->
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-black" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold">Aurila.io</span>
                </div>
                <p class="text-gray-300 text-lg leading-relaxed mb-8 max-w-md">
                    AI-powered content creation platform that helps modern startups and content creators build better
                    content faster.
                </p>

                <!-- Newsletter Signup -->
                <div class="mb-8">
                    <h4 class="text-white font-semibold mb-4">Stay Updated</h4>
                    <div class="flex gap-3">
                        <input type="email" placeholder="Enter your email"
                            class="flex-1 px-4 py-3 bg-gray-900 border border-gray-800 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-white transition-colors">
                        <button
                            class="px-6 py-3 bg-white text-black font-semibold rounded-lg hover:bg-gray-100 transition-colors">
                            Subscribe
                        </button>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="flex gap-4">
                    <a href="#"
                        class="w-12 h-12 bg-gray-900 hover:bg-white hover:text-black rounded-xl flex items-center justify-center transition-all duration-300 group">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-12 h-12 bg-gray-900 hover:bg-white hover:text-black rounded-xl flex items-center justify-center transition-all duration-300 group">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-12 h-12 bg-gray-900 hover:bg-white hover:text-black rounded-xl flex items-center justify-center transition-all duration-300 group">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-12 h-12 bg-gray-900 hover:bg-white hover:text-black rounded-xl flex items-center justify-center transition-all duration-300 group">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.097.118.112.221.083.343-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001 12.017.001z" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Navigation Links -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-6">Product</h3>
                <ul class="space-y-4">
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Features</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Pricing</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">API</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Integrations</a>
                    </li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Templates</a>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold text-lg mb-6">Company</h3>
                <ul class="space-y-4">
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">About Us</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Blog</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Careers</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Press</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Contact</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold text-lg mb-6">Support</h3>
                <ul class="space-y-4">
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Help Center</a>
                    </li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Documentation</a>
                    </li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Community</a>
                    </li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Status</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors text-base">Security</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="border-t border-gray-800 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex flex-col md:flex-row items-center gap-6">
                    <p class="text-gray-400 text-sm">&copy; 2024 Aurila.io. All rights reserved.</p>
                    <div class="flex gap-6 text-sm">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">Terms of Service</a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">Cookie Policy</a>
                    </div>
                </div>

                <div class="flex items-center gap-4 text-sm text-gray-400">
                    <span>Made with ❤️ for creators</span>
                </div>
            </div>
        </div>
    </div>
</footer>