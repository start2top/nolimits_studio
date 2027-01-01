@extends('layouts.public')

@section('title', 'Страница не найдена — No Limits')
@section('description', 'Страница не найдена. Вернитесь на главную No Limits, чтобы заказать сайт под ключ.')
@section('robots', 'noindex, follow')
@section('skip_schema', '1')
@section('skip_canonical', '1')
@section('skip_href', '#error')
@section('skip_label', 'К сообщению об ошибке')

@section('content')
            <section id="error" class="section">
                <div class="wrap">
                    <p class="eyebrow">Ошибка 404</p>
                    <h1>Страница не найдена</h1>
                    <p class="lead">Такой страницы нет. Проверьте адрес или перейдите на главную.</p>
                    <div class="hero-actions">
                        <a class="btn btn-accent" href="{{ url('/') }}">На главную</a>
                    </div>
                </div>
            </section>
@endsection
