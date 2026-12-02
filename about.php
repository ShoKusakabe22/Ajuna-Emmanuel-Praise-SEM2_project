<?php
require_once __DIR__ . '/config/db.php';
$page_title = 'Corporate History & Executive Governance';
require_once __DIR__ . '/includes/header.php';
?>

<main class="flex-grow-1">
    <!-- About Hero -->
    <section class="py-5 bg-navy border-bottom border-gold-subtle text-light text-center">
        <div class="container py-4">
            <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Our Foundation</span>
            <h1 class="display-5 fw-bold mb-3" style="font-family: var(--font-serif);">About Vitora Holdings</h1>
            <p class="lead text-secondary mx-auto" style="max-width: 650px;">
                Fostering catalytic growth, industrial transformation, and sustainable value creation across Sub-Saharan Africa.
            </p>
        </div>
    </section>

    <!-- Mission & Core Philosophy -->
    <section class="py-5">
        <div class="container py-3">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Strategic Mandate</span>
                    <h2 class="display-6 fw-bold mb-3" style="font-family: var(--font-serif);">Investing in People, Assets & Modern Systems</h2>
                    <p class="text-secondary" style="line-height: 1.8;">
                        Headquartered in Kampala, Uganda, Vitora Holdings operates as a diversified enterprise group with direct investments in green coffee agroforestry, fleet telematics, bonded freight logistics, and emergency healthcare distribution.
                    </p>
                    <p class="text-secondary" style="line-height: 1.8;">
                        Our core conviction is that sustainable enterprise value cannot be achieved through passive financial capital alone. We provide active operational stewardship, technical IoT systems, and long-term partnership to our portfolio entities.
                    </p>

                    <div class="row g-3 mt-2">
                        <div class="col-sm-6">
                            <div class="p-3 bg-navy-card rounded border border-gold-subtle">
                                <h6 class="fw-bold text-gold mb-1"><i class="bi bi-shield-check me-2"></i>Ethical Transparency</h6>
                                <p class="small text-secondary mb-0">Rigorous corporate governance complying with international B2B direct-trade standards.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-navy-card rounded border border-gold-subtle">
                                <h6 class="fw-bold text-gold mb-1"><i class="bi bi-graph-up-arrow me-2"></i>Long-Term Horizon</h6>
                                <p class="small text-secondary mb-0">Committed to generational compounding rather than speculative short-term extraction.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="assets/images/strategic-capital.jpg" alt="Vitora Headquarters" class="img-fluid rounded-4 shadow-lg border border-gold-subtle" onerror="this.src='assets/images/logo1.jpg';">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Corporate History Timeline -->
    <section class="py-5 bg-navy text-light border-top border-bottom border-gold-subtle">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Milestone Arc</span>
                <h2 class="display-6 fw-bold" style="font-family: var(--font-serif);">Decade of Transformation</h2>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="p-4 bg-navy-card rounded-3 border border-secondary-subtle h-100">
                        <div class="h3 fw-bold text-gold" style="font-family: var(--font-serif);">2015</div>
                        <h6 class="fw-bold mb-2">Foundation in Kampala</h6>
                        <p class="small text-secondary mb-0">
                            Established in Nakasero with an initial SME capitalization mandate to support rural agricultural cooperatives and cross-border transport operators.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 bg-navy-card rounded-3 border border-secondary-subtle h-100">
                        <div class="h3 fw-bold text-gold" style="font-family: var(--font-serif);">2020</div>
                        <h6 class="fw-bold mb-2">Regional Expansion & Telematics</h6>
                        <p class="small text-secondary mb-0">
                            Commissioned the Fuel Eco Tech telematics lab in Nairobi and formalized cold-chain freight transit agreements servicing the Port of Mombasa.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 bg-navy-card rounded-3 border border-secondary-subtle h-100">
                        <div class="h3 fw-bold text-gold" style="font-family: var(--font-serif);">2026</div>
                        <h6 class="fw-bold mb-2">Unified Dynamic Enterprise</h6>
                        <p class="small text-secondary mb-0">
                            Consolidated 4 core operational pillars with $50M+ in assets under active management and direct trade relationships across 12,000+ smallholders.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Executive Leadership Team -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge bg-gold text-dark text-uppercase small fw-bold mb-2">Governance</span>
                <h2 class="display-6 fw-bold" style="font-family: var(--font-serif);">Executive Leadership</h2>
                <p class="text-secondary mx-auto" style="max-width: 600px;">
                    Seasoned investment directors, telematics engineers, and supply-chain professionals guiding regional stewardship.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card text-center h-100">
                        <img src="assets/images/team-arthur-kizza.jpg" alt="Arthur Kizza" class="rounded-circle object-fit-cover mb-3 mx-auto border border-2 border-gold" style="width: 100px; height: 100px;" onerror="this.src='assets/images/logo1.jpg';">
                        <h5 class="fw-bold mb-1">Arthur Kizza</h5>
                        <div class="text-gold small fw-semibold mb-2">Managing Director & CEO</div>
                        <p class="text-secondary small mb-0">
                            Over 18 years spearheading private capital deployments, regional treasury management, and agroforestry value additions across East Africa.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card text-center h-100">
                        <img src="assets/images/team-sarah-namagembe.jpg" alt="Sarah Namagembe" class="rounded-circle object-fit-cover mb-3 mx-auto border border-2 border-gold" style="width: 100px; height: 100px;" onerror="this.src='assets/images/logo1.jpg';">
                        <h5 class="fw-bold mb-1">Sarah Namagembe</h5>
                        <div class="text-gold small fw-semibold mb-2">Chief Operating Officer</div>
                        <p class="text-secondary small mb-0">
                            Oversees multi-hub transit logistics, ISO export certifications, and operational workflows across Kenya, Uganda, and Tanzania.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card text-center h-100">
                        <img src="assets/images/team-david-okello.jpg" alt="David Okello" class="rounded-circle object-fit-cover mb-3 mx-auto border border-2 border-gold" style="width: 100px; height: 100px;" onerror="this.src='assets/images/logo1.jpg';">
                        <h5 class="fw-bold mb-1">David Okello</h5>
                        <div class="text-gold small fw-semibold mb-2">Head of Investments & Risk</div>
                        <p class="text-secondary small mb-0">
                            Architects portfolio risk modeling, credit restructuring, and equity syndication with international development finance institutions.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card text-center h-100">
                        <img src="assets/images/team-grace-nambi.jpg" alt="Grace Nambi" class="rounded-circle object-fit-cover mb-3 mx-auto border border-2 border-gold" style="width: 100px; height: 100px;" onerror="this.src='assets/images/logo1.jpg';">
                        <h5 class="fw-bold mb-1">Grace Nambi</h5>
                        <div class="text-gold small fw-semibold mb-2">Head of Legal & Compliance</div>
                        <p class="text-secondary small mb-0">
                            EAC trade jurisprudence specialist ensuring bonded transit compliance, cross-border intellectual property, and fair-trade ethics.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card text-center h-100">
                        <img src="assets/images/team-patrick-wamala.jpg" alt="Patrick Wamala" class="rounded-circle object-fit-cover mb-3 mx-auto border border-2 border-gold" style="width: 100px; height: 100px;" onerror="this.src='assets/images/logo1.jpg';">
                        <h5 class="fw-bold mb-1">Patrick Wamala</h5>
                        <div class="text-gold small fw-semibold mb-2">Director of Telematics & IoT</div>
                        <p class="text-secondary small mb-0">
                            Leads embedded hardware architecture, sensor mesh diagnostics, and digital fuel tracking systems for the Fuel Eco Tech division.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
