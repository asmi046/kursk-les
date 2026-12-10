@extends('layouts.all')

@section('main')
    <section id="cart-thanks" class="cart-thanks section__first">
        <div class="container">
            <x-breadcrumbs.main title="Заказ оформлен" parent-title="Корзина" :parent-href="route('cart')" />

            <div class="cart-thanks__layout">
                <div class="cart-thanks__main">
                    <div class="cart-thanks__icon" aria-hidden="true">
                        <svg class="sprite_icon"><use xlink:href="#icon-check"></use></svg>
                    </div>

                    <h1 class="section-head cart-thanks__title">Спасибо за заказ!</h1>

                    <p class="cart-thanks__lead">
                        @if ($order)
                            Ваш заказ №{{ $order->id }} успешно оформлен.
                        @else
                            Ваш заказ успешно оформлен.
                        @endif
                        Мы уже получили его и скоро позвоним вам, чтобы подтвердить состав и сроки доставки.
                    </p>

                    <div class="cart-thanks__actions">
                        <a class="button" href="{{ route('home') }}">На главную</a>
                        <a class="button button--outline" href="{{ route('catalog') }}">Перейти в каталог</a>
                    </div>

                    <h2 class="cart-thanks__steps-title">Что происходит дальше</h2>
                    <ol class="cart-thanks__steps">
                        <li class="cart-thanks__step">
                            <span class="cart-thanks__step-num" aria-hidden="true">1</span>
                            <div>
                                <h3 class="cart-thanks__step-title">Подтверждение менеджером</h3>
                                <p>Проверим наличие материалов и позвоним в рабочее время, чтобы согласовать заказ и способ доставки.</p>
                            </div>
                        </li>
                        <li class="cart-thanks__step">
                            <span class="cart-thanks__step-num" aria-hidden="true">2</span>
                            <div>
                                <h3 class="cart-thanks__step-title">Оплата и чек</h3>
                                @if ($order?->payment_status === 'succeeded')
                                    <p>Оплата уже прошла успешно. Кассовый чек будет направлен на контакты, указанные при оформлении.</p>
                                @else
                                    <p>После подтверждения заказа можно будет оплатить его онлайн или по согласованию с менеджером. Чек придёт на ваши контакты.</p>
                                @endif
                            </div>
                        </li>
                        <li class="cart-thanks__step">
                            <span class="cart-thanks__step-num" aria-hidden="true">3</span>
                            <div>
                                <h3 class="cart-thanks__step-title">Отправка через СДЭК</h3>
                                <p>После сборки посылка передаётся в СДЭК. Трек-номер для отслеживания доставки в пункт выдачи или курьером придёт в уведомлении СДЭК.</p>
                            </div>
                        </li>
                    </ol>
                </div>

                <aside class="cart-thanks__sidebar">
                    @if ($order)
                        <div class="cart-thanks__card">
                            <div class="cart-thanks__card-head">
                                <h2 class="cart-thanks__card-title">Заказ №{{ $order->id }}</h2>
                                <span class="cart-thanks__badge cart-thanks__badge--{{ $order->payment_status }}">
                                    {{ $order->payment_status_text ?? 'Принят в обработку' }}
                                </span>
                            </div>

                            <ul class="cart-thanks__items">
                                @foreach ($order->items as $item)
                                    <li class="cart-thanks__item">
                                        <div class="cart-thanks__item-info">
                                            @if ($item->product_slug)
                                                <a href="{{ route('product.show', $item->product_slug) }}">{{ $item->product_name }}</a>
                                            @else
                                                <span>{{ $item->product_name }}</span>
                                            @endif
                                            <small>
                                                @if ($item->color)Цвет: {{ $item->color }} · @endif
                                                {{ $item->quantity }} шт. × {{ number_format((float) $item->price, 0, '', ' ') }} ₽
                                            </small>
                                        </div>
                                        <span class="cart-thanks__item-sum">
                                            {{ number_format((float) $item->price * $item->quantity, 0, '', ' ') }} ₽
                                        </span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="cart-thanks__totals">
                                <div class="cart-thanks__row">
                                    <span>Товары</span>
                                    <span>{{ number_format((float) $order->items_summ, 0, '', ' ') }} ₽</span>
                                </div>
                                <div class="cart-thanks__row">
                                    <span>Доставка</span>
                                    <span>{{ number_format((float) $order->delivery_price, 0, '', ' ') }} ₽</span>
                                </div>
                                <div class="cart-thanks__row cart-thanks__row--total">
                                    <span>Итого</span>
                                    <span>{{ number_format((float) $order->total_summ, 0, '', ' ') }} ₽</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (contact('phone') || contact('email'))
                        <div class="cart-thanks__support">
                            <h2 class="cart-thanks__support-title">Остались вопросы по заказу?</h2>
                            <p>Напишите или позвоните нам — менеджер поможет уточнить статус и детали доставки.</p>
                            @if (contact('phone'))
                                <a class="cart-thanks__contact" href="tel:{{ phone_format(contact('phone')) }}">{{ contact('phone') }}</a>
                            @endif
                            @if (contact('email'))
                                <a class="cart-thanks__contact" href="mailto:{{ contact('email') }}">{{ contact('email') }}</a>
                            @endif
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
@endsection
