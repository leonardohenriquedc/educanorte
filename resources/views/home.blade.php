@extends('layouts.app')

@section('title', 'Educanorte | Educação que transforma vidas')

@section('content')
    @php
        $courseCategories = [
            [
                'slug' => 'cursos-livres',
                'name' => 'Cursos Livres',
                'interest' => 'Cursos livres',
                'description' => 'Formações para desenvolver novas habilidades e ampliar suas possibilidades.',
                'courses' => ['Neuropsicopedagogia com Educação Especial e Inclusiva'],
                'empty_message' => '',
            ],
            [
                'slug' => 'graduacao',
                'name' => 'Graduação',
                'interest' => 'Graduação',
                'description' => 'Conheça os cursos de graduação disponíveis na Educanorte.',
                'courses' => ['Educação Física (Licenciatura)', 'Administração', 'Geografia', 'Pedagogia', 'Neuropsicopedagogia'],
                'empty_message' => '',
            ],
            [
                'slug' => 'pos-graduacao',
                'name' => 'Pós-graduação',
                'interest' => 'Pós-graduação',
                'description' => 'Aprofunde conhecimentos e avance na sua trajetória profissional.',
                'courses' => ['Docência no Ensino Superior', 'Neuropsicopedagogia com Educação Especial e Inclusiva', 'Saúde Pública: Saúde Indígena e da Família'],
                'empty_message' => '',
            ],
            [
                'slug' => 'mba',
                'name' => 'MBA',
                'interest' => 'MBA',
                'description' => 'Converse com a equipe sobre as opções de MBA disponíveis.',
                'courses' => [],
                'empty_message' => 'Fale com a equipe para consultar as opções e turmas de MBA.',
            ],
            [
                'slug' => 'mestrado',
                'name' => 'Mestrado',
                'interest' => 'Mestrado',
                'description' => 'Consulte as possibilidades de formação em nível de mestrado.',
                'courses' => [],
                'empty_message' => 'Consulte a equipe sobre as opções de mestrado e as instituições parceiras.',
            ],
            [
                'slug' => 'doutorado',
                'name' => 'Doutorado',
                'interest' => 'Doutorado',
                'description' => 'Conheça as possibilidades de continuidade acadêmica.',
                'courses' => [],
                'empty_message' => 'Consulte a equipe sobre as opções de doutorado e as instituições parceiras.',
            ],
        ];
    @endphp

    <header class="site-header">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 lg:px-8">
            <a class="brand" href="{{ route('home') }}" aria-label="Educanorte — início">
                <img src="{{ asset('media/educanorte-emblema.webp') }}" alt="" width="48" height="48">
                <span>Educa<span class="brand__accent">norte</span></span>
            </a>

            <button
                class="menu-toggle"
                type="button"
                aria-controls="primary-nav"
                aria-expanded="false"
                aria-label="Abrir menu"
                data-menu-toggle
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Navegação principal" data-site-nav>
                <ul class="primary-nav__list">
                    @foreach ($courseCategories as $category)
                        <li class="primary-nav__item primary-nav__item--mega" data-mega-item>
                            <button
                                class="nav-menu-trigger"
                                id="menu-trigger-{{ $category['slug'] }}"
                                type="button"
                                aria-expanded="false"
                                aria-haspopup="true"
                                aria-controls="menu-panel-{{ $category['slug'] }}"
                                data-menu-trigger
                            >
                                {{ $category['name'] }}
                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </button>

                            <div class="mega-menu" id="menu-panel-{{ $category['slug'] }}" role="region" aria-labelledby="menu-trigger-{{ $category['slug'] }}">
                                <div class="mega-menu__inner">
                                    <div class="mega-menu__intro">
                                        <p class="eyebrow">Modalidade</p>
                                        <h2>{{ $category['name'] }}</h2>
                                        <p>{{ $category['description'] }}</p>
                                        <a class="mega-menu__cta" href="#matricula" data-course-select="{{ $category['interest'] }}">
                                            Fale com a equipe <span aria-hidden="true">→</span>
                                        </a>
                                    </div>

                                    <div class="mega-menu__content">
                                        @if (count($category['courses']) > 0)
                                            <p class="mega-menu__label">Cursos disponíveis</p>
                                            <div class="mega-menu__course-list">
                                                @foreach ($category['courses'] as $program)
                                                    <a class="mega-menu__course" href="#matricula" data-course-select="{{ $category['interest'] }}" data-program-select="{{ $program }}">
                                                        <span>{{ $program }}</span><span aria-hidden="true">↗</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="mega-menu__empty">
                                                <span class="mega-menu__empty-icon" aria-hidden="true">＋</span>
                                                <div>
                                                    <p>{{ $category['empty_message'] }}</p>
                                                    <a href="#matricula" data-course-select="{{ $category['interest'] }}">Consultar opções <span aria-hidden="true">→</span></a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                    <li class="primary-nav__item"><a class="primary-nav__link" href="#matricula">Pré-matrícula</a></li>
                    <li class="primary-nav__item"><a class="primary-nav__link" href="#sobre">Sobre</a></li>
                </ul>
            </nav>

            <a class="button button--small header-cta" href="#matricula">
                Fale com a equipe <span aria-hidden="true">↗</span>
            </a>
        </div>
    </header>

    <main>
        <section class="hero-section" id="inicio">
            <div class="hero-carousel" data-hero-carousel role="region" aria-label="Banners em destaque" aria-roledescription="carrossel">
                <div class="hero-slider hero-slider--full" data-hero-slider>
                    <figure class="hero-slide is-active" data-hero-slide aria-hidden="false">
                        <img src="{{ asset('media/hero-libras-docencia.webp') }}" alt="Matrículas abertas para Libras com Docência no Ensino Superior" fetchpriority="high">
                    </figure>
                    <figure class="hero-slide" data-hero-slide aria-hidden="true">
                        <img src="{{ asset('media/hero-pos-graduacao.webp') }}" alt="Pós-graduação em Docência no Ensino Superior" loading="lazy">
                    </figure>
                    <figure class="hero-slide" data-hero-slide aria-hidden="true">
                        <img src="{{ asset('media/hero-ensino-medio.webp') }}" alt="Educação de jovens e adultos e ensino médio" loading="lazy">
                    </figure>
                    <figure class="hero-slide" data-hero-slide aria-hidden="true">
                        <img src="{{ asset('media/hero-fundamental.webp') }}" alt="Educação de jovens e adultos e ensino fundamental" loading="lazy">
                    </figure>
                </div>

                <button class="slider-arrow slider-arrow--overlay slider-arrow--previous" type="button" aria-label="Destaque anterior" data-hero-previous>
                    <span aria-hidden="true">←</span>
                </button>
                <button class="slider-arrow slider-arrow--overlay slider-arrow--next" type="button" aria-label="Próximo destaque" data-hero-next>
                    <span aria-hidden="true">→</span>
                </button>

                <div class="hero-slider-controls" aria-label="Controles do carrossel">
                    <div class="slider-dots" aria-label="Selecionar destaque">
                        <button class="slider-dot is-active" type="button" aria-label="Destaque 1" aria-current="true" data-hero-dot="0"></button>
                        <button class="slider-dot" type="button" aria-label="Destaque 2" aria-current="false" data-hero-dot="1"></button>
                        <button class="slider-dot" type="button" aria-label="Destaque 3" aria-current="false" data-hero-dot="2"></button>
                        <button class="slider-dot" type="button" aria-label="Destaque 4" aria-current="false" data-hero-dot="3"></button>
                    </div>
                    <button class="slider-pause" type="button" aria-label="Pausar apresentação" aria-pressed="false" data-hero-toggle>
                        <span aria-hidden="true" data-hero-toggle-icon>Ⅱ</span>
                    </button>
                </div>
            </div>
        </section>

        <section class="section section--courses" id="cursos">
            <div class="mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-24">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Encontre seu caminho</p>
                        <h2>Uma formação para cada novo objetivo</h2>
                    </div>
                    <p>Explore as modalidades e converse com nossa equipe para saber mais sobre as oportunidades disponíveis.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @php
                        $modalities = [
                            ['number' => '01', 'name' => 'Cursos livres', 'description' => 'Aprenda novas habilidades e amplie seus conhecimentos.', 'value' => 'Cursos livres'],
                            ['number' => '02', 'name' => 'Cursos técnicos', 'description' => 'Prepare-se para novos desafios com formação profissional.', 'value' => 'Cursos técnicos'],
                            ['number' => '03', 'name' => 'Graduação', 'description' => 'Construa uma base sólida para a sua trajetória profissional.', 'value' => 'Graduação'],
                            ['number' => '04', 'name' => 'Pós-graduação', 'description' => 'Aprofunde conhecimentos e continue avançando.', 'value' => 'Pós-graduação'],
                            ['number' => '05', 'name' => 'Mestrado', 'description' => 'Conheça possibilidades para seguir sua jornada acadêmica.', 'value' => 'Mestrado'],
                            ['number' => '06', 'name' => 'Doutorado', 'description' => 'Descubra caminhos para ampliar sua atuação e pesquisa.', 'value' => 'Doutorado'],
                        ];
                    @endphp

                    @foreach ($modalities as $modality)
                        <article class="course-card">
                            <div class="course-card__topline">
                                <span class="course-card__number">{{ $modality['number'] }}</span>
                                <span class="course-card__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M3.5 7.5 12 4l8.5 3.5L12 11 3.5 7.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                                        <path d="M7 9v5.1c0 1.5 2.2 2.8 5 2.8s5-1.3 5-2.8V9M20.5 8v6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                                        <circle cx="20.5" cy="16.2" r="1" fill="currentColor" />
                                    </svg>
                                </span>
                            </div>
                            <h3>{{ $modality['name'] }}</h3>
                            <p>{{ $modality['description'] }}</p>
                            <a class="course-card__link" href="#matricula" data-course-select="{{ $modality['value'] }}">
                                Tenho interesse <span aria-hidden="true">→</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="mission-section" id="sobre">
            <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 lg:grid-cols-[0.85fr_1.15fr] lg:items-center lg:px-8 lg:py-20">
                <div>
                    <p class="eyebrow eyebrow--light">Nossa missão</p>
                    <h2>Educação para transformar histórias e abrir novas possibilidades.</h2>
                </div>
                <div class="mission-content">
                    <p>Na Educanorte, acreditamos no conhecimento como ferramenta de transformação pessoal e social. Nosso trabalho é aproximar pessoas de oportunidades de formação.</p>
                    <a class="button" href="#parcerias">Conheça nossos parceiros <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>

        <section class="section section--partners" id="parcerias">
            <div class="mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-24">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Parcerias</p>
                        <h2>Instituições parceiras</h2>
                    </div>
                    <p>Uma rede de colaboração que aproxima estudantes de novas experiências de aprendizagem.</p>
                </div>

                <div class="partner-carousel" role="region" aria-label="Carrossel de instituições parceiras">
                    <div class="partner-carousel__toolbar">
                        <span>Conheça algumas das nossas parcerias</span>
                        <button class="partner-toggle" type="button" aria-pressed="false" data-partner-toggle>
                            <span aria-hidden="true">Ⅱ</span> <span data-partner-toggle-label>Pausar carrossel</span>
                        </button>
                    </div>

                    <div class="partner-marquee" data-partner-marquee>
                        <div class="partner-track">
                            <div class="partner-group">
                                <article class="partner-card">
                                    <div class="partner-card__logo"><img src="{{ asset('media/partners/uca-university.webp') }}" alt="UCA University — mestrado, doutorado e pós-doutorado" loading="lazy"></div>
                                    <h3 class="sr-only">UCA University</h3>
                                    <p>Promover a educação como ferramenta de transformação pessoal e social, com ensino de qualidade e acessível.</p>
                                </article>
                                <article class="partner-card">
                                    <div class="partner-card__logo"><img src="{{ asset('media/partners/faculdade-dominius.webp') }}" alt="Faculdade Dominius" loading="lazy"></div>
                                    <h3 class="sr-only">Faculdade Dominius</h3>
                                    <p>Promover educação superior de qualidade, formando profissionais que contribuem para o desenvolvimento da região.</p>
                                </article>
                                <article class="partner-card">
                                    <div class="partner-card__logo"><img src="{{ asset('media/partners/educacional-goncalves.webp') }}" alt="Educacional Gonçalves" loading="lazy"></div>
                                    <h3 class="sr-only">Educacional Gonçalves</h3>
                                    <p>Capacitar profissionais com conhecimento prático e aplicável, gerando resultados para empresas e alunos.</p>
                                </article>
                                <article class="partner-card">
                                    <div class="partner-card__logo"><img src="{{ asset('media/partners/grupo-estude-mais.webp') }}" alt="Grupo Estude Mais" loading="lazy"></div>
                                    <h3 class="sr-only">Grupo Estude Mais</h3>
                                    <p>Uma parceria para aproximar mais pessoas de oportunidades de formação e aprendizagem.</p>
                                </article>
                            </div>
                            <div class="partner-group" aria-hidden="true">
                                <article class="partner-card">
                                    <div class="partner-card__logo"><img src="{{ asset('media/partners/uca-university.webp') }}" alt="" loading="lazy"></div>
                                    <p>Promover a educação como ferramenta de transformação pessoal e social, com ensino de qualidade e acessível.</p>
                                </article>
                                <article class="partner-card">
                                    <div class="partner-card__logo"><img src="{{ asset('media/partners/faculdade-dominius.webp') }}" alt="" loading="lazy"></div>
                                    <p>Promover educação superior de qualidade, formando profissionais que contribuem para o desenvolvimento da região.</p>
                                </article>
                                <article class="partner-card">
                                    <div class="partner-card__logo"><img src="{{ asset('media/partners/educacional-goncalves.webp') }}" alt="" loading="lazy"></div>
                                    <p>Capacitar profissionais com conhecimento prático e aplicável, gerando resultados para empresas e alunos.</p>
                                </article>
                                <article class="partner-card">
                                    <div class="partner-card__logo"><img src="{{ asset('media/partners/grupo-estude-mais.webp') }}" alt="" loading="lazy"></div>
                                    <p>Uma parceria para aproximar mais pessoas de oportunidades de formação e aprendizagem.</p>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section--videos" id="conteudos">
            <div class="mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-24">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Canais de vendas</p>
                        <h2>Conteúdo que aproxima você do próximo passo</h2>
                    </div>
                    <p>Vídeos rápidos sobre cursos, campanhas, matrícula e vida acadêmica.</p>
                </div>

                <div class="video-grid grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="video-card">
                        <div class="video-frame">
                            <video controls preload="none" playsinline poster="{{ asset('media/banner-certificado.webp') }}" aria-label="Vídeo sobre certificado de competência">
                                <source src="{{ asset('media/video-certificado-competencia.mp4') }}" type="video/mp4">
                                Seu navegador não conseguiu reproduzir este vídeo.
                            </video>
                        </div>
                        <div class="video-card__copy"><span>Formação profissional</span><h3>Sua experiência vale certificado</h3></div>
                    </article>
                    <article class="video-card">
                        <div class="video-frame">
                            <video controls preload="none" playsinline poster="{{ asset('media/banner-educanorte-tocantins.webp') }}" aria-label="Vídeo sobre a Educanorte Tocantins">
                                <source src="{{ asset('media/video-educanorte-tocantins.mp4') }}" type="video/mp4">
                                Seu navegador não conseguiu reproduzir este vídeo.
                            </video>
                        </div>
                        <div class="video-card__copy"><span>Conheça a Educanorte</span><h3>Educanorte Tocantins</h3></div>
                    </article>
                    <article class="video-card">
                        <div class="video-frame">
                            <video controls preload="none" playsinline poster="{{ asset('media/banner-neuropedagogia.webp') }}" aria-label="Vídeo sobre Neuropsicopedagogia">
                                <source src="{{ asset('media/video-neuropsicopedagogia.mp4') }}" type="video/mp4">
                                Seu navegador não conseguiu reproduzir este vídeo.
                            </video>
                        </div>
                        <div class="video-card__copy"><span>Pós-graduação</span><h3>Neuropsicopedagogia e educação inclusiva</h3></div>
                    </article>
                    <article class="video-card">
                        <div class="video-frame">
                            <video controls preload="none" playsinline poster="{{ asset('media/banner-saude-publica.webp') }}" aria-label="Vídeo sobre Saúde Pública">
                                <source src="{{ asset('media/video-saude-publica.mp4') }}" type="video/mp4">
                                Seu navegador não conseguiu reproduzir este vídeo.
                            </video>
                        </div>
                        <div class="video-card__copy"><span>Pós-graduação</span><h3>Saúde pública: saúde indígena e da família</h3></div>
                    </article>
                    <article class="video-card">
                        <div class="video-frame">
                            <video controls preload="none" playsinline poster="{{ asset('media/banner-pos-graduacao-em-manaus.webp') }}" aria-label="Vídeo sobre pós-graduação em Manaus">
                                <source src="{{ asset('media/video-pos-graduacao-manaus.mp4') }}" type="video/mp4">
                                Seu navegador não conseguiu reproduzir este vídeo.
                            </video>
                        </div>
                        <div class="video-card__copy"><span>Estude em Manaus</span><h3>Pós-graduação em Manaus</h3></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="contact-section" id="matricula">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 py-20 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:px-8 lg:py-24">
                <div class="contact-copy" id="contato">
                    <p class="eyebrow eyebrow--light">Pré-matrícula</p>
                    <h2>Dê o próximo passo na sua formação.</h2>
                    <p>Conte um pouco sobre você e nossa equipe poderá ajudar a encontrar informações sobre a modalidade que procura.</p>
                    <div class="contact-details">
                        <a href="tel:+5592986088428"><span aria-hidden="true">☎</span> (92) 98608-8428</a>
                        <a href="mailto:vendas@educanorte.com"><span aria-hidden="true">✉</span> vendas@educanorte.com</a>
                    </div>
                </div>

                <form class="contact-form" action="https://api.whatsapp.com/send" method="get" target="_blank" rel="noopener" data-contact-form>
                    <input type="hidden" name="phone" value="5592986088428">
                    <input type="hidden" name="program" value="" data-program-interest>
                    <input type="hidden" name="text" value="Olá! Gostaria de receber informações sobre os cursos da Educanorte." data-whatsapp-message>

                    <div class="contact-form__heading">
                        <span class="contact-form__icon" aria-hidden="true">↗</span>
                        <div><h3>Vamos conversar?</h3><p>Preencha seus dados para continuar pelo WhatsApp.</p></div>
                    </div>

                    <label for="contact-name">Nome</label>
                    <input id="contact-name" name="name" type="text" autocomplete="name" placeholder="Como podemos chamar você?" required>

                    <label for="contact-email">E-mail</label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" placeholder="voce@email.com" required>

                    <label for="contact-course">Tenho interesse em</label>
                    <select id="contact-course" name="course" required>
                        <option value="" selected disabled>Selecione uma modalidade</option>
                        <option value="Cursos livres">Cursos livres</option>
                        <option value="Cursos técnicos">Cursos técnicos</option>
                        <option value="Graduação">Graduação</option>
                        <option value="Pós-graduação">Pós-graduação</option>
                        <option value="MBA">MBA</option>
                        <option value="Mestrado">Mestrado</option>
                        <option value="Doutorado">Doutorado</option>
                    </select>

                    <button class="button contact-form__submit" type="submit">Continuar no WhatsApp <span aria-hidden="true">→</span></button>
                    <p class="contact-form__note">Seus dados serão usados para preencher uma mensagem que você poderá revisar antes de enviar.</p>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
            <div class="footer-top">
                <div class="footer-brand-block">
                    <a class="brand brand--footer" href="{{ route('home') }}" aria-label="Educanorte — início">
                        <img src="{{ asset('media/educanorte-emblema.webp') }}" alt="" width="44" height="44">
                        <span>Educa<span class="brand__accent">norte</span></span>
                    </a>
                    <p>Educação que transforma vidas. Conhecimento que constrói futuros.</p>
                </div>
                <div class="footer-column">
                    <h2>Explore</h2>
                    <a href="#cursos">Cursos</a>
                    <a href="#parcerias">Instituições parceiras</a>
                    <a href="#conteudos">Conteúdos</a>
                </div>
                <div class="footer-column">
                    <h2>Fale com a gente</h2>
                    <a href="tel:+5592986088428">(92) 98608-8428</a>
                    <a href="mailto:vendas@educanorte.com">vendas@educanorte.com</a>
                    <a href="#matricula">Pré-matrícula</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ now()->year }} Educanorte.com</span>
                <a href="#inicio">Voltar ao início <span aria-hidden="true">↑</span></a>
            </div>
        </div>
    </footer>
@endsection
