<footer class="page-footer">
    <div class="page-footer__top">
        <div class="uk-container">
            <div class="uk-grid uk-grid-small uk-child-width-1-2@l uk-child-width-1-2@s" data-uk-grid>
                <div>
                    <div class="uk-margin-medium">
                        @include('components.logo-link')
                    </div>
                    <div class="uk-margin-medium">
                        <p>Encontre a moto ideal com procedência garantida, condições facilitadas e atendimento especializado para você pilotar com segurança e confiança todos os dias.</p>
                    </div>
                    <div class="uk-margin-medium">
                        <div class="support">
                            <a class="support__link" href="tel:5555999999999">
                                <div class="support__icon"><i class="fas fa-headset"></i></div>
                                <div class="support__desc">
                                    <div class="support__label">Fale Conosco</div>
                                    <div class="support__phone">(55) 9 9999-9999</div>
                                </div>
                            </a>
                            </div>
                    </div>
                    <div class="uk-margin-medium">
                        <div class="social">
                            <ul class="social-list">
                                <li class="social-list__item"><a class="social-list__link" href="#!"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="social-list__item"><a class="social-list__link" href="#!"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>


                <div>
                    <div class="page-footer__column page-footer__info">
                        <div class="uk-h4">Informações adicionais</div>
                        <ul class="info-list">
                            <li>
                                <div class="info-list-item">
                                    <div class="info-list-item__title">Endereço</div>
                                    <div class="info-list-item__value">Avenida dom pedro II</div>
                                </div>
                            </li>
                            <li>
                                <div class="info-list-item">
                                    <div class="info-list-item__title">E-mail</div>
                                    <div class="info-list-item__value">seuemail@mail.com.br</div>
                                </div>
                            </li>
                            <li>
                                <div class="info-list-item">
                                    <div class="info-list-item__title">Horario de atendimento</div>
                                    <div class="info-list-item__value">Segunda - Sexta: <br>08:00 às 11:45hs e 13:30 às 17:45</div>
                                    <div class="info-list-item__value">Sábado: <br> 08:00 às 12:00hs</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-footer__bottom">
        <div class="uk-container">
            <div class="uk-text-center">© 2026 Alemão Motos e Consórcios. Todos os direitos reservados.</div>
        </div>
    </div>
    <div id="offcanvas" data-uk-offcanvas="flip: true; overlay: true; mode: push">
        <div class="uk-offcanvas-bar">
            <button class="uk-offcanvas-close" type="button" data-uk-close=""></button>
            <div class="uk-margin">
                <div class="logo">
                    @include('components.logo-link')
                </div>
            </div>
            <div class="uk-margin">
                <ul class="uk-nav uk-nav-default uk-nav-parent-icon" data-uk-nav>

                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('home') }}">Sobre Nós</a></li>
                    <li><a href="{{ route('home') }}">Estoque</a></li>
                    <li><a href="{{ route('home') }}">Contato</a></li>
                </ul>
            </div>
            <div class="uk-margin-auto-top">
                <div class="support"><a class="support__link" href="tel:5555999999999">
                        <div class="support__icon"><i class="fas fa-headset"></i></div>
                        <div class="support__desc">
                            <div class="support__label">Talk with our support</div>
                            <div class="support__phone">(55) 9 9999-9999</div>
                        </div>
                    </a></div>
            </div>
        </div>
    </div>
    <div class="uk-modal-full uk-modal" id="modal-search" data-uk-modal>
        <div class="uk-modal-dialog uk-flex uk-flex-center uk-flex-middle" data-uk-height-viewport>
            <button class="uk-modal-close-full" type="button" data-uk-close></button>
            <form class="uk-search uk-search-large">
                <input class="uk-search-input uk-text-center" type="search" placeholder="Search..." autofocus>
            </form>
        </div>
    </div>
</footer>
