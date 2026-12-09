@extends('layouts.main')
@section('content')
<style>
        .banner_title {
            margin-bottom: 20px !important;
        }
        .eyebrow {
            font-size: 35px !important;
        }
    </style>
    <section class="hero-content home-hero">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-12">
                    <div class="banner_content" data-aos="fade-up" data-aos-duration="1000">
                        <p class="eyebrow">{{ $banner->title }} </p>
                        {!! $banner->description !!}
                        <a href="{{ route('about') }}">
                            <button class="explore-button" type="button">Explore More</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="banner-video-section">
        <div class="container">
            <header class="banner-video-heading">
                {{-- <p>THE WJREEVESAUTHOR BOOKS</p> --}}
                <h2>Book Trailers</h2>
            </header>
            <div class="row">
                @php
                    $bookVideos = [
                        ['path' => $banner->video, 'poster' => data_get($banner, 'video_poster'), 'title' => 'The Underbelly: A Proletariat Novel'],
                        ['path' => $banner->video2, 'poster' => data_get($banner, 'video2_poster'), 'title' => 'The Blonde with Half a Face'],
                    ];
                    $videoMimeTypes = [
                        'mp4' => 'video/mp4',
                        'webm' => 'video/webm',
                        'ogg' => 'video/ogg',
                        'ogv' => 'video/ogg',
                        'avi' => 'video/x-msvideo',
                        'mov' => 'video/quicktime',
                        'mkv' => 'video/x-matroska',
                        'm4v' => 'video/mp4',
                    ];
                @endphp
                @foreach ($bookVideos as $bookVideo)
                    @if ($bookVideo['path'])
                        @php
                            $videoExtension = strtolower(pathinfo($bookVideo['path'], PATHINFO_EXTENSION));
                        @endphp
                    <div class="col-md-6 mb-4">
                        <article class="banner-video-card">
                            <button
                                class="banner-video-card__open"
                                type="button"
                                data-book-video-open
                                data-video-src="{{ asset($bookVideo['path']) }}"
                                data-video-type="{{ $videoMimeTypes[$videoExtension] ?? 'video/mp4' }}"
                                data-video-title="{{ $bookVideo['title'] }}"
                                @if ($bookVideo['poster']) data-video-poster="{{ asset($bookVideo['poster']) }}" @endif
                                aria-label="Play {{ $bookVideo['title'] }} trailer">
                                @if ($bookVideo['poster'])
                                    <img src="{{ asset($bookVideo['poster']) }}" alt="">
                                @endif
                                <span class="banner-video-card__play" aria-hidden="true"><span></span></span>
                            </button>
                            <h2 class="banner-video-card__title">{{ $bookVideo['title'] }}</h2>
                            <a class="banner-video-card__button explore-button" href="{{ route('book.shop') }}">
                                Explore the Book
                            </a>
                        </article>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <div class="modal fade book-video-modal" id="bookVideoModal" tabindex="-1" aria-labelledby="bookVideoModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="bookVideoModalTitle"></h2>
                    <button type="button" class="btn-close btn-close-white" data-book-video-close aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <video id="bookVideoModalPlayer" controls playsinline></video>
                </div>
            </div>
        </div>
    </div>

    <style>
        .banner-video-section {
            padding: 48px 0 34px;
            background: #000;
        }

        .banner-video-heading {
            margin-bottom: 30px;
            text-align: center;
        }

        .banner-video-heading p {
            margin: 0 0 6px;
            color: #dd1017;
            font-family: "Manrope", sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .banner-video-heading h2 {
            margin: 0;
            color: #fff;
            font-family: "Bebas Neue", sans-serif;
            font-size: 58px;
            font-weight: 400;
            line-height: 1.1;
        }

        .banner-video-card {
            height: 100%;
            padding: 0 0 12px;
            color: #fff;
            text-align: center;
        }

        .banner-video-card__open {
            position: relative;
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            padding: 0;
            border: 0;
            border-radius: 6px;
            background: #000;
            cursor: pointer;
        }

        .banner-video-card__open img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .banner-video-card__play {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
        }

        .banner-video-card__play::before {
            position: absolute;
            width: 64px;
            height: 64px;
            border: 1px solid #fff;
            border-radius: 50%;
            background: rgb(0 0 0 / 45%);
            content: "";
        }

        .banner-video-card__play span {
            z-index: 1;
            width: 0;
            height: 0;
            margin-left: 5px;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
            border-left: 15px solid #fff;
        }

        .banner-video-card__open:hover .banner-video-card__play::before {
            background: rgb(0 0 0 / 70%);
        }

        .book-video-modal .modal-dialog {
            max-width: min(1120px, 94vw);
        }

        .book-video-modal .modal-content {
            overflow: hidden;
            border: 1px solid rgb(255 255 255 / 15%);
            border-radius: 6px;
            background: #050505;
            color: #fff;
        }

        .book-video-modal .modal-header {
            padding: 14px 20px;
            border-bottom-color: rgb(255 255 255 / 15%);
        }

        .book-video-modal .modal-title {
            margin: 0;
            font-family: "Bebas Neue", sans-serif;
            font-size: 26px;
            font-weight: 400;
        }

        .book-video-modal .modal-body {
            padding: 0;
            background: #000;
        }

        .book-video-modal video {
            display: block;
            width: 100%;
            max-height: 78vh;
            background: #000;
        }

        .banner-video-card__title {
            min-height: 56px;
            margin: 18px 0 -5px;
            color: #fff;
            font-family: "Bebas Neue", sans-serif;
            font-size: 25px;
            font-weight: 400;
            line-height: 1.15;
        }

        .banner-video-card__button {
            display: inline-flex;
            width: auto;
            min-width: 190px;
            height: 46px;
            align-items: center;
            justify-content: center;
            padding: 0 22px;
            color: #111 !important;
            text-decoration: none;
            text-transform: uppercase;
            transition: background-color 160ms ease, color 160ms ease;
        }

        @media (max-width: 767.98px) {
            .banner-video-section {
                padding: 38px 0 24px;
            }

            .banner-video-heading h2 {
                font-size: 42px;
            }

            .banner-video-card__title {
                min-height: 0;
                font-size: 23px;
            }
        }
    </style>

    <section class="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="about-img">
                        <img class="img-fluid" src="{{ asset($page->image) }}" alt="About The Underbelly book">
                    </div>
                    <div class="about-content">
                        <h2 class="about-title">{{ $page->name }}</h2>
                        {!! $page->content !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="my-books-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <h2 class="my-books-title  animate__animated animate__bounce animate__infinite animate__slow">
                        {{ $section[0]->value }}
                    </h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="owl-carousel owl-theme books-slider">
                        @foreach ($product as $p)
                            @php
                                $allImages = collect();
                                if ($p->primaryImage) {
                                    $allImages->push($p->primaryImage);
                                }
                                if ($p->galleryImages && $p->galleryImages->count() > 0) {
                                    foreach ($p->galleryImages as $gImg) {
                                        $allImages->push($gImg);
                                    }
                                }
                                if ($allImages->isEmpty() && isset($p->images) && count($p->images) > 0) {
                                    $allImages = collect($p->images);
                                }
                            @endphp
                            <div class="item">
                                <div class="book-card">
                                    <div class="swiper mySwiper2">
                                        <div class="swiper-wrapper">
                                            @if ($allImages->count() > 0)
                                                @foreach ($allImages as $img)
                                                    <div class="swiper-slide">
                                                        <img class="img-fluid" src="{{ asset($img->image_path) }}"
                                                            alt="{{ $p->name }}" />
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="swiper-slide">
                                                    <img class="img-fluid" src="{{ asset('asset/images/book1.png') }}"
                                                        alt="{{ $p->name }}" />
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div thumbsSlider="" class="swiper mySwiper">
                                        <div class="swiper-wrapper">
                                            @if ($allImages->count() > 0)
                                                @foreach ($allImages as $img)
                                                    <div class="swiper-slide">
                                                        <span class="dots-click"></span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="swiper-slide">
                                                    <span class="dots-click"></span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="book-content">
                                    <h3>{{ $p->name }}</h3>
                                    @if (!empty($p->link))
                                        <a href="{{ $p->link }}" target="_blank"><button type="button">Buy From
                                                 Barnes & Noble</button></a>
                                    @else
                                        <button type="button">Coming Soon</button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        section.my-books-section.mahs {
            padding-top: 70px;
        }

        .video-content img {
            width: 100vw;
        }
    </style>




    <section class="explore-more">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="my-books-title  animate__animated animate__bounce animate__infinite animate__slow">
                        {{ $section[1]->value }}</h2>
                </div>
            </div>
            <div class="owl-carousel owl-theme books-slider1">
                @foreach ($product as $p)
                    <div class="item">
                        <div class="row align-items-center">
                            <div class="col-lg-6 col-md-6 col-6">
                                <div class="explore-main">
                                    <div class="explore-more-image">
                                        <img class="img-fluid explore-background"
                                            src="{{ asset('asset/images/explore_more.png') }}" alt="A quiet city walkway">
                                    </div>
                                    <div class="explore-more-book">
                                        <img class="img-fluid"
                                            src="{{ $p->primaryImage && $p->primaryImage->image_path ? asset($p->primaryImage->image_path) : asset('asset/images/book1.png') }}"
                                            alt="{{ $p->name }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-6">
                                <div class="explore-more-content" data-aos="fade-left" data-aos-duration="1500">
                                    <h2>{{ $p->name }}</h2>
                                    <div class="explore-more-desc">
                                        <p>{!! $p->description !!}</p>
                                    </div>
                                    @if (!empty($p->link))
                                        <a href="{{ $p->link }}" target="_blank"><button class="explore-button"
                                                type="button">Buy From Barnes & Noble</button></a>
                                    @else
                                        <button class="explore-button" type="button">Coming Soon</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        .video-content iframe {
            margin-bottom: -7px;
            width: 100%;
            height: 100vh;
        }
    </style>
    <section class="video-section" data-aos="zoom-in" data-aos-duration="1000">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="video-content">
                        {{-- <img class="img-fluid" src="{{ asset('asset/images/video_section.png') }}" alt=""> --}}
                        <iframe width="560" height="315" src="{{ $section[2]->value }}"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <section class="testinomial">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="testinomial-heading">
                        <h2 class=" animate__animated animate__bounce animate__infinite animate__slow">
                            {{ $section[3]->value }}</h2>
                        <p>{{ $section[4]->value }}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="owl-carousel owl-theme testinomial-slider">
                        @foreach ($testimonial as $t)
                            <div class="item">
                                <a href="{{ !empty($t->link) ? $t->link : 'javascript:void(0)' }}"
                                    {!! !empty($t->link) ? 'target="_blank"' : '' !!}>
                                    <div class="testinomial-card {{ $t->is_featured ? 'is-featured' : '' }}">
                                        @if ($t->is_featured)
                                            <img class="featured-badge"
                                                src="{{ asset('asset/images/featured-star.svg') }}"
                                                alt="Featured testimonial">
                                        @endif
                                        <h5 style="color: #ff754c;">
                                            @for ($i = 0; $i < $t->rating; $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </h5>
                                        <div class="test-cont">
                                            {!! $t->description !!}
                                        </div>
                                        <div class="testinomial-profile">
                                            <img class="testinomial-avatar" src="{{ asset($t->image) }}"
                                                alt="Angela Moss">
                                            <div class="testinomial-info">
                                                <h6>{{ $t->title }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
@endsection
@section('css')
    <style>

    </style>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('bookVideoModal');
            const modalPlayer = document.getElementById('bookVideoModalPlayer');
            const modalTitle = document.getElementById('bookVideoModalTitle');
            const videoModal = new bootstrap.Modal(modalElement);

            function stopModalVideo() {
                modalPlayer.pause();
                modalPlayer.removeAttribute('src');
                modalPlayer.querySelectorAll('source').forEach(function (source) {
                    source.removeAttribute('src');
                });
                modalPlayer.replaceChildren();
                modalPlayer.load();
            }

            const modalVisibilityObserver = new MutationObserver(function () {
                if (!modalElement.classList.contains('show')) {
                    stopModalVideo();
                }
            });
            modalVisibilityObserver.observe(modalElement, {
                attributes: true,
                attributeFilter: ['class'],
            });

            modalElement.querySelector('[data-book-video-close]').addEventListener('click', function () {
                stopModalVideo();
                videoModal.hide();
            });

            document.querySelectorAll('[data-book-video-open]').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    modalTitle.textContent = trigger.dataset.videoTitle;
                    const videoSource = document.createElement('source');
                    videoSource.src = trigger.dataset.videoSrc;
                    videoSource.type = trigger.dataset.videoType;
                    modalPlayer.replaceChildren(videoSource);

                    if (trigger.dataset.videoPoster) {
                        modalPlayer.poster = trigger.dataset.videoPoster;
                    } else {
                        modalPlayer.removeAttribute('poster');
                    }

                    modalPlayer.load();
                    videoModal.show();
                });
            });

            modalElement.addEventListener('shown.bs.modal', function () {
                modalPlayer.play().catch(function () {});
            });

            modalElement.addEventListener('hide.bs.modal', stopModalVideo);
            modalElement.addEventListener('hidden.bs.modal', stopModalVideo);
        });
    </script>
@endsection
