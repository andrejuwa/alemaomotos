<div class="section-products section-products--2">
    <div class="uk-section-large uk-container">
        <div class="section-title uk-text-center">
            <img src="assets/img/logo-dark.svg" alt="">

            <h3 class="uk-h2">Escolha sua proxima moto</h3>
        </div>
        <div class="section-content">
            <div class="uk-text-center uk-margin-medium-bottom">
                <p>Encontre o modelo ideal com qualidade garantida, ótimas condições e atendimento especializado.<br>Trabalhamos com motos revisadas e selecionadas para oferecer segurança, desempenho e excelente custo-benefício em cada negociação.</p>
            </div>
            <div data-uk-filter=".js-filter">
                @php
                    $tags = [
                        "sports" => "Esportivas",
                        "latest" => "Últimos modelos",
                        "hot" => "Melhores ofertas",
                        ];
                @endphp
                <ul class="uk-subnav uk-subnav-pill uk-flex-center uk-margin-medium-bottom">
                    <li class="uk-active" data-uk-filter-control><a href="#">Todos</a></li>
                    @foreach($tags as $tag => $label)
                        <li data-uk-filter-control="[data-tags*='{{ $tag }}']"><a href="#">{{ $label }}</a></li>
                    @endforeach
                </ul>
                <ul class="js-filter uk-grid uk-grid-medium uk-child-width-1-3@l uk-child-width-1-2@s" data-uk-grid>
                    @for($c = 1; $c <= 6; $c++)
                        <li data-tags="{{ array_rand($tags) }} {{ array_rand($tags) }}">
                            <div class="product-item uk-transition-toggle">
                                <div class="product-item__head">
                                    <div>
                                        <div class="product-item__name">
                                            <a href="#">FAN 125 KS</a>
                                        </div>
                                        <div class="product-item__manufacturer">Honda</div>
                                    </div>
                                    <div>
                                        <div class="product-item__price">R$ 9500,00</div>
                                    </div>
                                </div>
                                <div class="product-item__media uk-inline-clip uk-inline">
                                    <img src="{{ asset('componentes/moto-corte.jpeg') }}" alt="Modelo da moto" />
                                    <a class="uk-transition-fade" href="#">
                                        <div class="uk-overlay-cover uk-overlay-primary"></div>
                                        <div class="uk-position-center">
                                            <span uk-icon="icon: plus; ratio: 2"></span>
                                        </div>
                                    </a>
                                    <button class="product-item__whish btn-whish">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                                <div class="product-item__info">
                                    <ul class="list-info">
                                        <li class="list-info-item">
                                            <div class="list-info-item__title">Ano</div>
                                            <div class="list-info-item__value">2021</div>
                                        </li>
                                        <li class="list-info-item">
                                            <div class="list-info-item__title">Categoria</div>
                                            <div class="list-info-item__value">Esportiva</div>
                                        </li>
                                        <li class="list-info-item">
                                            <div class="list-info-item__title">Marca</div>
                                            <div class="list-info-item__value">Honda</div>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </li>
                    @endfor

                </ul>
            </div>
            <div class="uk-text-center uk-margin-medium-top"><a class="uk-button uk-button-danger" href="page-products.html">Ver mais</a></div>
        </div>
    </div>
</div>
