<?php get_header(); ?>
<main class="site-wrap">
    <section class="hero" id="top">
        <h1>Best VPNs in 2026</h1>
        <p>Find the fastest, most secure VPN for streaming, privacy, and unrestricted browsing. Compare top providers and grab exclusive deals.</p>
        <a class="btn btn-primary" href="#top-vpns">Compare Top VPNs</a>
    </section>

    <section id="top-vpns">
        <h2 class="section-title">Top 5 VPN Deals</h2>
        <div class="vpn-grid">
            <?php
            $vpns = [
                [
                    'name' => 'NordVPN',
                    'rating' => '★★★★★ 4.9/5',
                    'price' => '$3.39/mo',
                    'features' => ['Threat Protection', '5,800+ servers', 'Fast NordLynx protocol'],
                ],
                [
                    'name' => 'ExpressVPN',
                    'rating' => '★★★★★ 4.8/5',
                    'price' => '$6.67/mo',
                    'features' => ['TrustedServer tech', '105 countries', 'Excellent streaming speed'],
                ],
                [
                    'name' => 'Surfshark',
                    'rating' => '★★★★☆ 4.7/5',
                    'price' => '$2.49/mo',
                    'features' => ['Unlimited devices', 'CleanWeb ad-block', 'Great value plans'],
                ],
                [
                    'name' => 'CyberGhost',
                    'rating' => '★★★★☆ 4.6/5',
                    'price' => '$2.19/mo',
                    'features' => ['Optimized streaming servers', 'NoSpy servers', '45-day refund policy'],
                ],
                [
                    'name' => 'PIA',
                    'rating' => '★★★★☆ 4.5/5',
                    'price' => '$2.03/mo',
                    'features' => ['Open-source apps', '10,000+ servers', 'Advanced customization'],
                ],
            ];

            foreach ($vpns as $vpn) :
                ?>
                <article class="vpn-card">
                    <h3 class="vpn-name"><?php echo esc_html($vpn['name']); ?></h3>
                    <p class="rating"><?php echo esc_html($vpn['rating']); ?></p>
                    <p class="price"><?php echo esc_html($vpn['price']); ?></p>
                    <ul class="features">
                        <?php foreach ($vpn['features'] as $feature) : ?>
                            <li><?php echo esc_html($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="btn btn-deal" href="AFFILIATE_LINK_HERE" rel="nofollow sponsored noopener" target="_blank">Get Deal</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section>
        <h2 class="section-title">VPN Comparison Table</h2>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>VPN</th>
                    <th>Rating</th>
                    <th>Price / Month</th>
                    <th>Server Network</th>
                    <th>Best For</th>
                </tr>
                </thead>
                <tbody>
                <tr><td>NordVPN</td><td>4.9/5</td><td>$3.39</td><td>5,800+</td><td>Security + Speed</td></tr>
                <tr><td>ExpressVPN</td><td>4.8/5</td><td>$6.67</td><td>3,000+</td><td>Streaming</td></tr>
                <tr><td>Surfshark</td><td>4.7/5</td><td>$2.49</td><td>3,200+</td><td>Unlimited Devices</td></tr>
                <tr><td>CyberGhost</td><td>4.6/5</td><td>$2.19</td><td>9,000+</td><td>Beginner Friendly</td></tr>
                <tr><td>PIA</td><td>4.5/5</td><td>$2.03</td><td>10,000+</td><td>Power Users</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="faq">
        <h2 class="section-title">Frequently Asked Questions</h2>

        <div class="faq-item">
            <button class="faq-question" type="button">What is the best VPN in 2026?</button>
            <div class="faq-answer"><p>NordVPN is our top pick overall thanks to its strong security tools, speed, and wide server coverage.</p></div>
        </div>

        <div class="faq-item">
            <button class="faq-question" type="button">Are VPNs legal to use?</button>
            <div class="faq-answer"><p>VPNs are legal in most countries, but always review local regulations and platform terms before use.</p></div>
        </div>

        <div class="faq-item">
            <button class="faq-question" type="button">Will a VPN slow down my internet?</button>
            <div class="faq-answer"><p>Any VPN may reduce speed slightly, but premium providers minimize this with optimized protocols and server routing.</p></div>
        </div>

        <div class="faq-item">
            <button class="faq-question" type="button">Can I use one VPN account on multiple devices?</button>
            <div class="faq-answer"><p>Yes. Most top VPNs support multiple simultaneous connections, and Surfshark offers unlimited device connections.</p></div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
