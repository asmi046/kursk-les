@extends('layouts.all')

@section('main')
    <section class="restaurant-hero section__first" aria-label="Эксклюзивное предложение для кафе и ресторанов">
        <div class="container">
            <h1 class="restaurant-hero__title">
                Эксклюзивное предложение <br>
                <span>для кафе и ресторанов</span>
            </h1>
        </div>
    </section>

    <x-restaurant-offer-section />
@endsection
