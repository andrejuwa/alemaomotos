<header class="page-header page-header--2 page-header-transparent">
    <div class="page-header__inner">
        <div class="page-header__left">
            <div class="logo">
                <a class="logo__link" href="index.html">
                    <div class="logo__icon">
                        <img src="{{ asset('componentes/logos/logo-sem-fundo.png') }}" alt="KeyMoto">
                    </div>
                </a>
            </div>
        </div>
        <div class="page-header__center">
            <nav class="page-nav" data-uk-navbar>
                <ul class="uk-navbar-nav">
                    <li>
                        <a href="#">Home</a>
                        <div class="uk-navbar-dropdown">
                            <ul class="uk-nav uk-navbar-dropdown-nav">
                                <li><a href="index.html">Home 1</a></li>
                                <li><a href="page-home-2.html">Home 2</a></li>
                            </ul>
                        </div>
                    </li>
                    <li><a href="typography.html">Sobre nós</a></li>
                    <li><a href="typography.html">Estoque</a></li>
                    <li><a href="page-contacts.html">Contato</a></li>
                </ul>
            </nav>
        </div>
        <div class="page-header__right">
            <a class="uk-navbar-toggle search-btn" href="#modal-search" data-uk-search-icon data-uk-toggle></a>
            <div class="page-header__support">
                <div class="support">
                    <a class="support__link" href="tel:5555999999999">
                        <div class="support__icon">
                            <img src="{{ asset('componentes/img/icons/phone.svg') }}" alt="phone">
                        </div>
                        <div class="support__desc">
                            <div class="support__label">Fale conosco!</div>
                            <div class="support__phone">(55) 9 9999-9999</div>
                        </div>
                    </a>
                </div>
            </div>

            <a class="uk-navbar-toggle menu-btn" href="#offcanvas" data-uk-toggle>
                <img src="{{ asset('componentes/img/icons/menu.svg') }}" alt="menu">
            </a>
        </div>
    </div>
</header>
