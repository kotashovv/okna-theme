<?php get_header(); ?>

<div class="wrapper">
	<header class="header" aria-label="Шапка сайта">
		<div class="container">
			<div class="header__container">
				<div class="header__logo">
					<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/logo.png" alt="РћРєРЅРѕ РўСЋРЅРёРЅРі" class="header__logo-img">
				</div>

				<nav class="header__menu" id="menu" aria-label="Главное меню">
					<ul class="header__list">
						<li class="header__item"><a href="#services" class="header__link">Услуги</a></li>
						<li class="header__item js-hide-if-no-prices section-hidden"><a href="#prices" class="header__link">Цены</a></li>
						<li class="header__item"><a href="#calc" class="header__link">Калькулятор</a></li>
						<li class="header__item"><a href="#cases" class="header__link">Кейсы</a></li>
						<li class="header__item"><a href="#contacts" class="header__link">Контакты</a></li>
					</ul>
				</nav>

				<div class="header__actions">
					<a href="#calc" class="button header__call-action header__call-action_calc" data-da=".header__actions,480,first" data-strapi="headerCtaText" aria-label="Калькулятор">
						<svg class="header__count-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2" />
							<path d="M7 7h2v2H7V7zm4 0h2v2h-2V7zm4 0h2v2h-2V7zM7 11h2v2H7v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2zM7 15h2v2H7v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2z" fill="currentColor" />
						</svg>
						<span data-strapi="headerCtaText">Рассчитать</span>
					</a>
					<a href="tel:89870915171" class="header__phone" data-da="#menu,640,last" data-strapi="headerPhoneLink">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 24C5.383 24 0 18.617 0 12C0 5.383 5.383 0 12 0C18.617 0 24 5.383 24 12C24 18.617 18.617 24 12 24ZM12 1C5.935 1 1 5.935 1 12C1 18.065 5.935 23 12 23C18.065 23 23 18.065 23 12C23 5.935 18.065 1 12 1Z" fill="#0096D9" />
							<path d="M15.404 18.9786C10.931 18.9786 5 13.0466 5 8.57363C5 7.60963 5.365 6.71462 6.027 6.05262L6.702 5.46363C7.308 4.85263 8.479 4.83062 9.135 5.48662L10.261 6.94563C10.547 7.22463 10.728 7.66063 10.728 8.12563C10.728 8.59063 10.547 9.02663 10.218 9.35463L9.519 10.2376C10.396 12.2596 11.779 13.6466 13.735 14.4626L14.645 13.7376C15.323 13.0826 16.41 13.0876 17.082 13.7586L18.443 14.7986C19.17 15.5196 19.17 16.6226 18.492 17.2996L17.949 17.9246C17.264 18.6126 16.369 18.9766 15.405 18.9766L15.404 18.9786ZM7.905 5.97863C7.709 5.97863 7.523 6.05563 7.384 6.19463L6.709 6.78362C6.261 7.23263 6 7.87663 6 8.57363C6 12.7246 11.831 17.9786 15.404 17.9786C16.1 17.9786 16.745 17.7176 17.217 17.2446L17.76 16.6196C18.072 16.3076 18.071 15.8386 17.783 15.5506L16.422 14.5106C16.085 14.1796 15.616 14.1796 15.329 14.4676L13.905 15.6046L13.638 15.5026C11.216 14.5776 9.48 12.8426 8.478 10.3456L8.37 10.0756L9.472 8.68963C9.65 8.50763 9.727 8.32263 9.727 8.12563C9.727 7.92863 9.65 7.74362 9.51 7.60462L8.384 6.14562C8.287 6.05462 8.102 5.97863 7.905 5.97863Z" fill="#0096D9" />
						</svg>
						<span data-strapi="headerPhone">8&nbsp;(987)&nbsp;091&nbsp;51&nbsp;71</span>
					</a>
					<a href="https://t.me/..." class="header__social header__outline-button" aria-label="Написать в Telegram" data-strapi="headerTelegramUrl">
						<svg width="21" height="18" viewBox="0 0 21 18" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g clip-path="url(#clip0_4004_8570)">
								<path
									d="M21 0.63765L17.6782 17.2506C17.6782 17.2506 17.2134 18.4025 15.9367 17.8501L8.27243 12.0204L8.23689 12.0032C9.27215 11.081 17.3 3.92047 17.6509 3.59589C18.194 3.09321 17.8568 2.79395 17.2262 3.17367L5.36803 10.6443L0.793179 9.11728C0.793179 9.11728 0.0732318 8.86323 0.00397103 8.31082C-0.066201 7.7575 0.816873 7.45824 0.816873 7.45824L19.4671 0.200062C19.4671 0.200062 21 -0.468074 21 0.63765Z"
									fill="#0096D9" />
							</g>
							<defs>
								<clipPath id="clip0_4004_8570">
									<rect width="21" height="18" fill="white" />
								</clipPath>
							</defs>
						</svg>

					</a>
					<button type="button" class="header__menu-button header__outline-button" id="menu-button" aria-label="Открыть меню">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path
								d="M23 11H1C0.447715 11 0 11.4477 0 12C0 12.5523 0.447715 13 1 13H23C23.5523 13 24 12.5523 24 12C24 11.4477 23.5523 11 23 11Z"
								fill="#0096D9" />
							<path
								d="M23 4H1C0.447715 4 0 4.44771 0 5C0 5.55228 0.447715 6 1 6H23C23.5523 6 24 5.55228 24 5C24 4.44771 23.5523 4 23 4Z"
								fill="#0096D9" />
							<path
								d="M23 18H1C0.447715 18 0 18.4477 0 19C0 19.5523 0.447715 20 1 20H23C23.5523 20 24 19.5523 24 19C24 18.4477 23.5523 18 23 18Z"
								fill="#0096D9" />
						</svg>

					</button>
				</div>
			</div>
		</div>
	</header>
	<main class="main">
		<section class="hero hero_bg" aria-label="Главный экран">
			<div class="hero__bg" id="hero-bg" style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/img/hero.png');">
				<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/hero.png" alt="" role="presentation" data-strapi="heroImage" id="hero-bg-img">
			</div>
			<div class="hero__overlay" aria-hidden="true"></div>
			<div class="hero__container container">
				<div class="hero__content">
					<h1 class="hero__title" data-strapi="heroTitle">Установка окон от компании от 750 рублей</h1>
					<p class="hero__subtitle" data-strapi="heroSubtitle">Выезд замерщика за 1 день</p>
					<ul class="hero__benefits">
						<li>Бесплатный замер в 3 городах и области:</li>
						<li>Акционная скидка на установку</li>
						<li>Бесплатную мойку окон</li>
						<li>Гарантия на монтаж 10 лет</li>
					</ul>
					<a href="#calc" class="hero__cta" data-strapi="heroCtaText">Заказать установку</a>
				</div>
				<div class="hero__advantages">
					<div class="hero__advantage">
						<div class="hero__advantage-icon" aria-hidden="true">📂</div>
						<div class="hero__advantage-title">Бесплатная доставка в пределах города</div>
						<p class="hero__advantage-text">Выезд замерщика производится по адресу клиента и компании для точного замера окон, чтобы избежать ошибок при заказе и монтаже</p>
					</div>
					<div class="hero__advantage">
						<div class="hero__advantage-icon" aria-hidden="true">✓</div>
						<div class="hero__advantage-title">Гарантия на монтаж</div>
						<p class="hero__advantage-text">Гарантия на монтаж распространяется на все виды работ до 10 лет</p>
					</div>
					<div class="hero__advantage">
						<div class="hero__advantage-icon" aria-hidden="true">◑</div>
						<div class="hero__advantage-title">Качественная установка окон</div>
						<p class="hero__advantage-text">Бесплатная консультация по качественной установке окон</p>
					</div>
				</div>
			</div>
		</section>
		<section class="solutions" id="services">
			<div class="solutions__container container">
				<h2 class="solutions__title title2">Наши услуги</h2>

				<ul class="solutions__grid" data-strapi="solutionsList">
					<li class="solutions__card" data-strapi-template="solution">
						<div class="solutions__image-wrapper">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/solutions-01.png" alt="Логотип и балкон" class="solutions__image" data-strapi-field="solutionImage">
						</div>
						<div class="solutions__body">
							<div class="solutions__header">
								<h3 class="solutions__name" data-strapi-field="solutionName">Логотип/Балкон</h3>
							</div>
						</div>
					</li>

					<li class="solutions__card">
						<div class="solutions__image-wrapper">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/solutions-02.png" alt="Перепланировка квартиры" class="solutions__image">
						</div>
						<div class="solutions__body">
							<div class="solutions__header">
								<h3 class="solutions__name">Перепланировка квартиры</h3>
							</div>
						</div>
					</li>

					<li class="solutions__card">
						<div class="solutions__image-wrapper">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/solutions-03.png" alt="Москитные сетки" class="solutions__image">
						</div>
						<div class="solutions__body">
							<div class="solutions__header">
								<h3 class="solutions__name">Москитные сетки</h3>
							</div>
						</div>
					</li>

					<li class="solutions__card">
						<div class="solutions__image-wrapper">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/solutions-04.png" alt="Отделка откосов" class="solutions__image">
						</div>
						<div class="solutions__body">
							<div class="solutions__header">
								<h3 class="solutions__name">Отделка откосов</h3>
							</div>
						</div>
					</li>

					<li class="solutions__card">
						<div class="solutions__image-wrapper">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/solutions-05.png" alt="Фасады" class="solutions__image">
						</div>
						<div class="solutions__body">
							<div class="solutions__header">
								<h3 class="solutions__name">Фасады</h3>
							</div>
						</div>
					</li>

					<li class="solutions__card">
						<div class="solutions__image-wrapper">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/solutions-06.png" alt="Двери" class="solutions__image">
						</div>
						<div class="solutions__body">
							<div class="solutions__header">
								<h3 class="solutions__name">Двери</h3>
							</div>
						</div>
					</li>
				</ul>
			</div>
		</section>
		<section class="types types_cards">
			<div class="container">
				<h2 class="types__title title2">Типы пленок</h2>
				<div class="types-slider-wrap">
					<div class="swiper types-slider" id="types-slider" aria-label="Карусель типов пленок">
						<div class="swiper-wrapper" data-strapi="typesList">
							<div class="swiper-slide">
								<div class="types__card">
									<div class="types__card-image-wrap">
										<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/types-1.png" alt="Атермальная пленка" class="types__card-image" data-strapi-field="filmTypeImage">
									</div>
									<h3 class="types__card-title" data-strapi-field="filmTypeTitle">Атермальные</h3>
									<p class="types__card-desc" data-strapi-field="filmTypeDesc">Атермальная пленка служит для создания комфортных температур в помещении, в любое время года. В холода сохраняет тепло, а в летнее время защищает комнату от перегрева.</p>
									<a href="#calc" class="button types__card-btn js-calc-modal-open">Узнать точную стоимость</a>
								</div>
							</div>
							<div class="swiper-slide">
								<div class="types__card">
									<div class="types__card-image-wrap">
										<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/types-3.png" alt="Зеркальная пленка" class="types__card-image" data-strapi-field="filmTypeImage">
									</div>
									<h3 class="types__card-title" data-strapi-field="filmTypeTitle">Зеркальные</h3>
									<p class="types__card-desc" data-strapi-field="filmTypeDesc">Создать благоприятные условия в летнюю жару в помещении поможет солнцезащитная зеркальная пленка. Улучшая вид окон, пленка создаёт щит, поглощающий до 85% тепла и эффективно отражающий солнечный свет.</p>
									<a href="#calc" class="button types__card-btn js-calc-modal-open">Узнать точную стоимость</a>
								</div>
							</div>
							<div class="swiper-slide">
								<div class="types__card">
									<div class="types__card-image-wrap">
										<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/types-5.png" alt="Бронирующая пленка" class="types__card-image" data-strapi-field="filmTypeImage">
									</div>
									<h3 class="types__card-title" data-strapi-field="filmTypeTitle">Бронирующие</h3>
									<p class="types__card-desc" data-strapi-field="filmTypeDesc">Сделать стекло на окнах прочнее, защитить его от ударов, царапин, повреждений, обезопасить от механического воздействия помогает установка противоударной защитной пленки на стекло.</p>
									<a href="#calc" class="button types__card-btn js-calc-modal-open">Узнать точную стоимость</a>
								</div>
							</div>
							<div class="swiper-slide">
								<div class="types__card">
									<div class="types__card-image-wrap">
										<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/types-4.png" alt="Цветные и бронзовые пленки" class="types__card-image" data-strapi-field="filmTypeImage">
									</div>
									<h3 class="types__card-title" data-strapi-field="filmTypeTitle">Цветные и бронзовые</h3>
									<p class="types__card-desc" data-strapi-field="filmTypeDesc">Цветные тонировочные пленки защитят от ярких солнечных лучей, снизят нагрев помещения, «уберут» блики с компьютерных мониторов и телевизоров, повысят прочностные характеристики стекла.</p>
									<a href="#calc" class="button types__card-btn js-calc-modal-open">Узнать точную стоимость</a>
								</div>
							</div>
							<div class="swiper-slide">
								<div class="types__card">
									<div class="types__card-image-wrap">
										<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/types-2.png" alt="Виниловые пленки" class="types__card-image" data-strapi-field="filmTypeImage">
									</div>
									<h3 class="types__card-title" data-strapi-field="filmTypeTitle">Виниловые</h3>
									<p class="types__card-desc" data-strapi-field="filmTypeDesc">Виниловые пленки помогут внести в помещение гармонию, подчеркнуть его привлекательную индивидуальность. Оклейка окон пленкой из винила внесет свежесть и оригинальность, лаконично вливаясь в цветовую гамму ваших стен.</p>
									<a href="#calc" class="button types__card-btn js-calc-modal-open">Узнать точную стоимость</a>
								</div>
							</div>
							<div class="swiper-slide">
								<div class="types__card">
									<div class="types__card-image-wrap">
										<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/types-6.png" alt="Матовые и полупрозрачные" class="types__card-image" data-strapi-field="filmTypeImage">
									</div>
									<h3 class="types__card-title" data-strapi-field="filmTypeTitle">Матовые и полупрозрачные</h3>
									<p class="types__card-desc" data-strapi-field="filmTypeDesc">Матовые тонированные окна и стеклянные перегородки придают интерьеру определённую изысканность и стиль, создавая внутри него атмосферу комфорта и уюта.</p>
									<a href="#calc" class="button types__card-btn js-calc-modal-open">Узнать точную стоимость</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section class="about" id="about" aria-label="О нас">
			<div class="about__container">
				<div class="about__top">
					<div class="about__image-wrap">
						<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/solutions-03.png" alt="Офис с перегородками из тонированного стекла" class="about__image" data-strapi="aboutImage">
					</div>
					<div class="about__card">
						<h2 class="about__title" data-strapi="aboutTitle">О нас</h2>
						<p class="about__text" data-strapi="aboutText">Окнотюнинг — тонировка окон в Москве и области. Специализируемся на оклейке стекол плёнками: солнцезащита, декоративная тонировка, бронирование. Работаем с частными и корпоративными заказами. Широкий ассортимент материалов, гарантия на работу, индивидуальный подход к каждому клиенту.</p>
						<div class="about__service">
							<svg class="about__service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<path d="M7 17L17 7M17 7h-6M17 7v6" />
							</svg>
							<h3 class="about__service-title" data-strapi="aboutService1Title">Архитектурное тонирование</h3>
							<p class="about__service-desc" data-strapi="aboutService1Desc">Оклейка стекол специальными плёнками для снижения теплопритока, защиты от УФ и декора. Подходит для окон, витрин, фасадов и перегородок.</p>
						</div>
						<div class="about__service">
							<svg class="about__service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<path d="M7 17L17 7M17 7h-6M17 7v6" />
							</svg>
							<h3 class="about__service-title" data-strapi="aboutService2Title">Декоративная тонировка</h3>
							<p class="about__service-desc" data-strapi="aboutService2Desc">Применяется для декора и зонирования, может затемнять пространство и скрывать интерьер от посторонних глаз. Матовая, зеркальная, цветная плёнка.</p>
						</div>
					</div>
				</div>
				<div class="about__bottom">
					<div>
						<h3 class="about__areas-title" data-strapi="aboutAreasTitle">Области применения</h3>
						<ul class="about__areas-list" data-strapi="aboutAreasList">
							<li>Защита от ультрафиолета — сохранность мебели, отделки и техники от выцветания</li>
							<li>Снижение теплового излучения и перегрева помещений</li>
							<li>Снижение затрат на кондиционирование и комфортный микроклимат</li>
							<li>Скрытие помещения от посторонних глаз при сохранении освещённости</li>
							<li>Защитный эффект — стекло не разлетается осколками при повреждении</li>
						</ul>
						<p class="about__intro" data-strapi="aboutIntro">Требования к светопропусканию регламентируются нормами (в т.ч. СНиП 23-05). От выбора плёнки зависят инсоляция, прохождение УФ и ИК. Подобрать оптимальный вариант помогут наши специалисты.</p>
						<a href="#calc" class="about__cta js-calc-modal-open" data-strapi="aboutCtaText">Узнать стоимость</a>
					</div>
					<div class="about__before-after">
						<div class="about__before-after-swipe" id="beforeAfterSwipe" role="img" aria-label="Сравнение: окно до и после тонировки">
							<div class="about__before-after-after">
								<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/111.png" alt="После тонировки" data-strapi="aboutAfterImage">
							</div>
							<div class="about__before-after-before" id="beforeAfterBefore">
								<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/222.png" alt="До тонировки" data-strapi="aboutBeforeImage">
							</div>
							<span class="about__before-after-label _left">До</span>
							<span class="about__before-after-label _right">После</span>
							<div class="about__before-after-line" id="beforeAfterLine" aria-label="Перетащите для сравнения">
								<span class="about__before-after-handle"></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section class="measure-photo" id="measure-photo" aria-label="Расчёт стоимости по фото">
			<div class="container measure-photo__container">
				<h2 class="measure-photo__title" data-strapi="measurePhotoTitle">Расчет стоимости по фото</h2>
				<div class="measure-photo__inner">
					<div class="measure-photo__left">
						<div class="measure-photo__image-wrap">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/service_1.png" alt="Специалист с рулеткой для замера" class="measure-photo__image" data-strapi="measurePhotoImage">
						</div>
					</div>
					<div class="measure-photo__right">
						<div class="measure-photo__card">
							<h3 class="measure-photo__card-title" data-strapi="measurePhotoCardTitle">Расчет стоимости</h3>
							<p class="measure-photo__card-desc" data-strapi="measurePhotoCardDesc">Приложите фото для расчета стоимости</p>
							<form class="measure-photo__form" action="#" method="post">
								<div class="input input_light">
									<input type="text" class="input__input" name="name" placeholder="Ваше Имя" required>
								</div>
								<div class="input input_light">
									<input type="tel" class="input__input" name="phone" placeholder="+7 (000) 000-00-00" required>
								</div>
								<div class="measure-photo__upload">
									<p class="measure-photo__upload-hint">Нажмите чтобы загрузить файл</p>
									<label class="measure-photo__upload-btn">
										<input type="file" name="photo" class="measure-photo__file-input" accept=".jpeg,.jpg,.png,.pdf">
										<span class="measure-photo__upload-label">
											<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
												<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
												<polyline points="17 8 12 3 7 8" />
												<line x1="12" y1="3" x2="12" y2="15" />
											</svg>
											Загрузить файл
										</span>
									</label>
									<p class="measure-photo__upload-note">Файлы: jpeg, png, pdf до 10 мб.</p>
								</div>
								<button type="submit" class="button button_primary measure-photo__submit">Рассчитать стоимость</button>
								<label class="checkbox measure-photo__agree">
									<input type="checkbox" class="checkbox__input" name="privacy" required>
									<span class="checkbox__text">Соглашаюсь с <a href="#" class="measure-photo__privacy-link js-open-privacy">Политикой конфиденциальности</a></span>
								</label>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section class="call-measurer" id="call-measurer" aria-label="Вызвать замерщика">
			<div class="container call-measurer__container">
				<div class="call-measurer__inner">
					<div class="call-measurer__left">
						<h2 class="call-measurer__title" data-strapi="callMeasurerTitle">Пригласите специалиста</h2>
						<p class="call-measurer__subtitle" data-strapi="callMeasurerSubtitle">для точных замеров, выбора материала и цвета пленки</p>
						<p class="call-measurer__intro" data-strapi="callMeasurerIntro">Сделаем замеры, поможем выбрать внешний вид и расскажем о процессе монтажа.</p>
						<ul class="call-measurer__list">
							<li class="call-measurer__item">
								<span class="call-measurer__icon" aria-hidden="true">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
										<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
									</svg>
								</span>
								<span data-strapi="callMeasurerItem1">Ответим на все интересующие вас вопросы</span>
							</li>
							<li class="call-measurer__item">
								<span class="call-measurer__icon" aria-hidden="true">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
										<rect x="3" y="3" width="18" height="18" rx="2" />
										<path d="M3 9h18" />
										<path d="M9 21V9" />
									</svg>
								</span>
								<span data-strapi="callMeasurerItem2">Произведем полный комплекс замеров на объекте</span>
							</li>
							<li class="call-measurer__item">
								<span class="call-measurer__icon" aria-hidden="true">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
										<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
										<path d="M14 2v6h6" />
										<path d="M16 13H8" />
										<path d="M16 17H8" />
										<path d="M10 9H8" />
									</svg>
								</span>
								<span data-strapi="callMeasurerItem3">Предоставим образцы материалов и фотографии</span>
							</li>
							<li class="call-measurer__item">
								<span class="call-measurer__icon" aria-hidden="true">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
										<rect x="3" y="3" width="7" height="7" />
										<rect x="14" y="3" width="7" height="7" />
										<rect x="14" y="14" width="7" height="7" />
										<rect x="3" y="14" width="7" height="7" />
									</svg>
								</span>
								<span data-strapi="callMeasurerItem4">Объясним тонкости и нюансы монтажа</span>
							</li>
						</ul>
					</div>
					<div class="call-measurer__right">
						<div class="call-measurer__card">
							<div class="call-measurer__card-image-wrap">
								<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/service_1.png" alt="Специалист с рулеткой" class="call-measurer__card-image" data-strapi="callMeasurerCardImage">
							</div>
							<div class="call-measurer__card-body">
								<h3 class="call-measurer__card-title" data-strapi="callMeasurerCardTitle">Образцы пленок с собой</h3>
								<ul class="call-measurer__card-features">
									<li><span class="call-measurer__card-icon">🛡</span> Гиппоаллергенные материалы</li>
									<li><span class="call-measurer__card-icon">◎</span> Высокая детализация</li>
									<li><span class="call-measurer__card-icon">▤</span> Варианты пленки</li>
								</ul>
								<p class="call-measurer__card-bonus">Пробная оклейка в подарок!</p>
								<a href="#cta" class="button button_primary call-measurer__btn" data-strapi="callMeasurerBtnText">Вызвать замерщика</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<div class="prices-calc section-hidden" id="prices">
			<div class="prices-calc__container container">
				<h2 class="prices-calc__title title2">Цены</h2>

				<div class="prices-calc__wrapper">
					<div class="prices-calc__table-wrapper">
						<table class="prices-calc__table">
							<thead>
								<tr>
									<th class="prices-calc__head-cell">Тип пленки</th>
									<th class="prices-calc__head-cell">VLT/UVR/TSER</th>
									<th class="prices-calc__head-cell">Цена от, ₽/м²</th>
									<th class="prices-calc__head-cell">Срок монтажа</th>
								</tr>
							</thead>
							<tbody data-strapi="priceRows">
								<tr class="prices-calc__row" data-strapi-template="priceRow">
									<td class="prices-calc__type-cell">Атермальная</td>
									<td class="prices-calc__bars-cell">
										<div class="prices-calc__bar-container">
											<div class="prices-calc__bar" data-range="100"></div>
											<span class="prices-calc__percentage">100%</span>
										</div>
									</td>
									<td class="prices-calc__price-cell">РѕС' 500 в'Ѕ/РјВІ</td>
									<td class="prices-calc__term-cell">2–3 дня</td>
								</tr>

								<tr class="prices-calc__row">
									<td class="prices-calc__type-cell">Зеркальная</td>
									<td class="prices-calc__bars-cell">
										<div class="prices-calc__bar-container">
											<div class="prices-calc__bar" data-range="24"></div>
											<span class="prices-calc__percentage">100%</span>
										</div>
									</td>
									<td class="prices-calc__price-cell">РѕС' 500 в'Ѕ/РјВІ</td>
									<td class="prices-calc__term-cell">3–4 недели</td>
								</tr>

								<tr class="prices-calc__row">
									<td class="prices-calc__type-cell">Односторонняя</td>
									<td class="prices-calc__bars-cell">
										<div class="prices-calc__bar-container">
											<div class="prices-calc__bar" data-range="32"></div>
											<span class="prices-calc__percentage">100%</span>
										</div>
									</td>
									<td class="prices-calc__price-cell">РѕС' 500 в'Ѕ/РјВІ</td>
									<td class="prices-calc__term-cell">2 часа</td>
								</tr>

								<tr class="prices-calc__row">
									<td class="prices-calc__type-cell">Матовая</td>
									<td class="prices-calc__bars-cell">
										<div class="prices-calc__bar-container">
											<div class="prices-calc__bar" data-range="82"></div>
											<span class="prices-calc__percentage">100%</span>
										</div>
									</td>
									<td class="prices-calc__price-cell">РѕС' 500 в'Ѕ/РјВІ</td>
									<td class="prices-calc__term-cell">2–3 дня</td>
								</tr>

								<tr class="prices-calc__row">
									<td class="prices-calc__type-cell">Декор</td>
									<td class="prices-calc__bars-cell">
										<div class="prices-calc__bar-container">
											<div class="prices-calc__bar" data-range="43"></div>
											<span class="prices-calc__percentage">100%</span>
										</div>
									</td>
									<td class="prices-calc__price-cell">РѕС' 500 в'Ѕ/РјВІ</td>
									<td class="prices-calc__term-cell">3–4 недели</td>
								</tr>

								<tr class="prices-calc__row">
									<td class="prices-calc__type-cell">Бронеплёнка</td>
									<td class="prices-calc__bars-cell">
										<div class="prices-calc__bar-container">
											<div class="prices-calc__bar" data-range="67"></div>
											<span class="prices-calc__percentage">100%</span>
										</div>
									</td>
									<td class="prices-calc__price-cell">РѕС' 500 в'Ѕ/РјВІ</td>
									<td class="prices-calc__term-cell">2 часа</td>
								</tr>
							</tbody>
						</table>
					</div>

					<div class="prices-calc__footer">
						<p data-strapi="pricesFooter">
							Минимальный заказ 5000 ₽<br>
							Выезд Москва — бесплатно, МО — от 100 ₽/км<br>
							Доп. работы (жалюзи, высота/доступ) — по смете
						</p>

						<a href="#calc" class="button button_primary button_outline button_arrow js-calc-modal-open" data-strapi="pricesCtaText">Точный расчёт</a>
					</div>
				</div>
			</div>
		</div>
		<div id="calc" class="window-calc-page">

			<?php wca_render_calculator(); ?>

		</div>

		<script>
			let currentStep = 1;
			const totalSteps = 4;
			let qty = 0;
			const minSize = 100;
			let stepAnimationLock = false;
			let categorySwiper = null;
			let stepsSwiper = null;
			const reducedMotionQuery = window.matchMedia(
				"(prefers-reduced-motion: reduce)",
			);
			const pricing = {
				product: 3000,
				productOld: 8000,
				services: {
					srv1: 0,
					srv2: 122,
					srv3: 290,
				},
			};

			// ── INIT ──────────────────────────────────────────────────
			renderFooter();
			initSizeInputs();
			initPricing();
			initSwipers();
			window.addEventListener("load", initSwipers);

			// ── STEP NAVIGATION ───────────────────────────────────────
			function goToStep(step) {
				if (
					step < 1 ||
					step > totalSteps ||
					step === currentStep ||
					stepAnimationLock
				)
					return;
				if (currentStep === 1 && step > currentStep && !validateSizeStep()) return;

				const previousStep = currentStep;
				const previousPanel = document.getElementById("panel-" + previousStep);
				const nextPanel = document.getElementById("panel-" + step);
				const direction = step > previousStep ? "forward" : "backward";
				const leaveClass = "wcp-step-panel--leave-" + direction;
				const enterClass = "wcp-step-panel--enter-" + direction;
				const leaveDuration = reducedMotionQuery.matches ? 0 : 210;
				const enterDuration = reducedMotionQuery.matches ? 0 : 580;

				stepAnimationLock = true;
				previousPanel.classList.remove(
					"wcp-step-panel--enter-forward",
					"wcp-step-panel--enter-backward",
				);
				previousPanel.classList.add(leaveClass);

				updateTabs(step);
				currentStep = step;
				renderFooter();

				window.setTimeout(() => {
					previousPanel.classList.remove("wcp-step-panel--active", leaveClass);
					nextPanel.classList.add("wcp-step-panel--active", enterClass);

					window.setTimeout(() => {
						nextPanel.classList.remove(enterClass);
						stepAnimationLock = false;
					}, enterDuration);
				}, leaveDuration);
			}

			function updateTabs(step) {
				for (let i = 1; i <= totalSteps; i++) {
					const tab = document.getElementById("tab-" + i);
					tab.classList.remove("wcp-step--active", "wcp-step--done");
					const num = tab.querySelector(".wcp-step__num");
					if (i < step) {
						tab.classList.add("wcp-step--done");
					} else if (i === step) {
						tab.classList.add("wcp-step--active");
						num.innerHTML = "<span>" + i + "</span>";
					} else {
						num.innerHTML = "<span>" + i + "</span>";
					}
				}

				if (stepsSwiper) {
					stepsSwiper.slideTo(Math.max(0, step - 1));
				}
			}

			// ── FOOTER BUTTONS ────────────────────────────────────────
			function renderFooter() {
				const fa = document.getElementById("footerActions");
				fa.innerHTML = "";

				if (currentStep === 1) {
					const btn = mkBtn(
						"primary",
						'Выбрать объект для тонировки <span class="ico-arrow-right"></span>',
						() => goToStep(2),
					);
					fa.appendChild(btn);
				} else if (currentStep === 4) {
					const back = mkBtn(
						"secondary",
						'<span class="ico-arrow-left"></span> Назад',
						() => goToStep(currentStep - 1),
					);
					fa.appendChild(back);
				} else {
					const back = mkBtn(
						"secondary",
						'<span class="ico-arrow-left"></span> Назад',
						() => goToStep(currentStep - 1),
					);
					const labels = ["", "", "Выбрать тип пленки", "Подсчет"];
					const next = mkBtn(
						"primary",
						labels[currentStep] + ' <span class="ico-arrow-right"></span>',
						() => goToStep(currentStep + 1),
					);
					fa.appendChild(back);
					fa.appendChild(next);
				}
			}

			function mkBtn(type, html, cb) {
				const b = document.createElement("button");
				b.className = "wcp-btn wcp-btn--" + type;
				b.type = "button";
				b.innerHTML = html;
				b.onclick = cb;
				return b;
			}

			function initSwipers() {
				if (categorySwiper || stepsSwiper) return;

				if (typeof window.Swiper !== "function") {
					document.querySelectorAll(".wcp-slider__nav").forEach((button) => {
						button.style.display = "none";
					});
					return;
				}

				document.querySelectorAll(".wcp-slider__nav").forEach((button) => {
					button.style.display = "";
				});

				categorySwiper = new window.Swiper("#categorySlider", {
					watchOverflow: true,
					speed: 500,
					spaceBetween: 12,
					slidesPerView: "auto",
					navigation: {
						prevEl: ".wcp-categories-prev",
						nextEl: ".wcp-categories-next",
					},
					breakpoints: {
						921: {
							slidesPerView: 3,
							allowTouchMove: false,
						},
					},
				});

				stepsSwiper = new window.Swiper("#stepTabs", {
					watchOverflow: true,
					speed: 500,
					slidesPerView: "auto",
					navigation: {
						prevEl: ".wcp-steps-prev",
						nextEl: ".wcp-steps-next",
					},
					spaceBetween: 8,
					breakpoints: {
						921: {
							spaceBetween: 20,

							slidesPerView: 4,
							allowTouchMove: false,
						},
					},
				});

				updateTabs(currentStep);
			}

			// ── QTY ───────────────────────────────────────────────────
			function initSizeInputs() {
				["width", "height"].forEach((inputId) => {
					const input = document.getElementById(inputId);
					if (!input) return;

					input.addEventListener("input", () => {
						input.value = sanitizeSizeValue(input.value);
						toggleSizeError(input, !isValidSizeValue(input.value));
					});

					input.addEventListener("blur", () => {
						if (!input.value) {
							toggleSizeError(input, true);
							return;
						}

						if (!isValidSizeValue(input.value)) {
							input.value = String(minSize);
						}

						toggleSizeError(input, false);
					});
				});
			}

			function sanitizeSizeValue(value) {
				return value.replace(/\D/g, "").slice(0, 5);
			}

			function isValidSizeValue(value) {
				const numericValue = Number(value);
				return Number.isInteger(numericValue) && numericValue >= minSize;
			}

			function toggleSizeError(input, isInvalid) {
				const field = input.closest(".wcp-field");
				if (!field) return;
				field.classList.toggle("wcp-field--invalid", isInvalid);
			}

			function validateSizeStep() {
				const widthInput = document.getElementById("width");
				const heightInput = document.getElementById("height");
				const inputs = [widthInput, heightInput];

				let isStepValid = true;

				inputs.forEach((input) => {
					input.value = sanitizeSizeValue(input.value);
					const isValid = isValidSizeValue(input.value);
					toggleSizeError(input, !isValid);
					if (!isValid) isStepValid = false;
				});

				if (!isStepValid) {
					const firstInvalid = inputs.find(
						(input) => !isValidSizeValue(input.value),
					);
					if (firstInvalid) firstInvalid.focus();
				}

				return isStepValid;
			}

			function initPricing() {
				Object.keys(pricing.services).forEach((serviceId) => {
					const checkbox = document.getElementById(serviceId);
					if (!checkbox) return;
					checkbox.addEventListener("change", updatePricing);
				});

				updatePricing();
			}

			function updatePricing() {
				const servicesTotal = Object.entries(pricing.services).reduce(
					(sum, [serviceId, servicePrice]) => {
						const checkbox = document.getElementById(serviceId);
						return checkbox && checkbox.checked ? sum + servicePrice : sum;
					},
					0,
				);

				const total = pricing.product + servicesTotal;
				const totalOld = pricing.productOld + servicesTotal;

				document.getElementById("servicesPrice").textContent =
					formatPrice(servicesTotal);
				document.getElementById("productPrice").textContent = formatPrice(
					pricing.product,
				);
				document.getElementById("totalOldPrice").textContent =
					formatPrice(totalOld);
				document.getElementById("totalPrice").innerHTML =
					formatPriceNumber(total) + " <span>₽</span>";
			}

			function formatPrice(value) {
				return formatPriceNumber(value) + " ₽";
			}

			function formatPriceNumber(value) {
				return new Intl.NumberFormat("ru-RU").format(value);
			}

			function changeQty(delta) {
				qty = Math.max(0, qty + delta);
				document.getElementById("qtyVal").textContent = qty;
			}

			// ── OPTION SELECT ─────────────────────────────────────────
			function selectOption(el, group, price) {
				const parent = el.parentElement;
				parent
					.querySelectorAll(".wcp-option")
					.forEach((o) => o.classList.remove("wcp-option--selected"));
				el.classList.add("wcp-option--selected");
			}

			// ── CATEGORY TABS ─────────────────────────────────────────
			function selectCategory(el) {
				document
					.querySelectorAll(".wcp-category")
					.forEach((c) => c.classList.remove("wcp-category--active"));
				el.classList.add("wcp-category--active");
				if (categorySwiper) {
					const categorySlides = Array.from(
						document.querySelectorAll("#categorySlider .wcp-category"),
					);
					const activeIndex = categorySlides.indexOf(el);
					if (activeIndex >= 0) {
						categorySwiper.slideTo(activeIndex);
					}
				}
				goToStep(1);
			}
		</script>

		<section class="cases" id="cases">
			<div class="cases__container container">
				<h2 class="cases__title title2">Кейсы</h2>
				<div class="cases-slider-wrap">
					<div class="swiper cases-slider">
						<div class="swiper-wrapper" data-strapi="casesSlides">
							<div class="swiper-slide case" data-strapi-template="case" data-case-title="Тонирование окон" data-case-object="Окно ПВХ" data-case-district="Октябрьский" data-case-area="22 м²" data-case-qty="12 шт." data-case-term="1 день" data-case-review="Заказывали тонировку во всей квартире. Приехали в удобное время, всё сделали за один день. Окна выглядят аккуратно, без пузырей. Рекомендую.">
								<div class="case__images">
									<img style="display: block;" src="<?php echo get_template_directory_uri() . '/'; ?>img/Tonirovanie_okon_posle_2b3cbc90da.png" alt="">
								</div>
								<div class="case__body">
									<h3 class="case__title">Тонирование окон</h3>
									<div class="case__stats">
										<div class="case__stat"><span>Объект:</span> <strong>Окно ПВХ</strong></div>
										<div class="case__stat"><span>Район:</span> <strong>Октябрьский</strong></div>
										<div class="case__stat"><span>Кол-во:</span> <strong>12 шт.</strong></div>
										<div class="case__stat"><span>Площадь:</span> <strong>22 м²</strong></div>
										<div class="case__stat"><span>Срок:</span> <strong>1 день</strong></div>
									</div>
									<div class="case__review _dark">
										<div class="case__review-header">Отзыв клиента</div>
										<p class="case__review-text">Заказывали тонировку во всей квартире. Приехали в удобное время, всё сделали за один день. Окна выглядят аккуратно, без пузырей. Рекомендую.</p>
									</div>
									<button type="button" class="button button_arrow button_outline button_primary js-case-open">Подробнее</button>
								</div>
							</div>

							<div class="swiper-slide case" data-case-title="Тонировка перегородок в офисе">
								<div class="case__images">
									<img style="display: block;" src="<?php echo get_template_directory_uri() . '/'; ?>img/Montazh_moskitnyh_setok_posle_775004f142.png" alt="">
								</div>
								<div class="case__body">
									<h3 class="case__title">Тонировка перегородок в офисе</h3>
									<div class="case__stats">
										<div class="case__stat"><span>Объект:</span> <strong>Офис</strong></div>
										<div class="case__stat"><span>Район:</span> <strong>Центральный</strong></div>
										<div class="case__stat"><span>Кол-во:</span> <strong>10 шт.</strong></div>
										<div class="case__stat"><span>Площадь:</span> <strong>35 м²</strong></div>
										<div class="case__stat"><span>Срок:</span> <strong>1 день</strong></div>
									</div>
									<div class="case__review _dark">
										<div class="case__review-header">Отзыв клиента</div>
										<p class="case__review-text">Сделали тонировку стеклянных перегородок в кабинете. Стало намного комфортнее работать — появилось больше приватности, при этом помещение осталось светлым.</p>
									</div>
									<button type="button" class="button button_arrow button_outline button_primary js-case-open">Подробнее</button>
								</div>
							</div>

							<div class="swiper-slide case">
								<div class="case__images">
									<img style="display:block;" src="<?php echo get_template_directory_uri() . '/'; ?>img/Atermalnaya_plyonka_v_ofis_posle_caaa32140f.png" alt="">
								</div>
								<div class="case__body">
									<h3 class="case__title">Атермальная плёнка в офис</h3>
									<div class="case__stats">
										<div class="case__stat"><span>Объект:</span> <strong>Офис</strong></div>
										<div class="case__stat"><span>Район:</span> <strong>Центральный</strong></div>
										<div class="case__stat"><span>Кол-во:</span> <strong>8 шт.</strong></div>
										<div class="case__stat"><span>Площадь:</span> <strong>45 м²</strong></div>
										<div class="case__stat"><span>Срок:</span> <strong>1 день</strong></div>
									</div>
									<div class="case__review _dark">
										<div class="case__review-header">Отзыв клиента</div>
										<p class="case__review-text">Тонировали окна в переговорной — солнце слепило и жара была невыносимая. Поставили атермальную плёнку: в помещении стало комфортно.</p>
									</div>
									<button type="button" class="button button_arrow button_outline button_primary js-case-open">Подробнее</button>
								</div>
							</div>

							<div class="swiper-slide case">
								<div class="case__images">
									<img style="display:block;" src="<?php echo get_template_directory_uri() . '/'; ?>img/Razdvizhnye_setki_na_lodzhiyu_posle_51be047da7.png" alt="">
								</div>
								<div class="case__body">
									<h3 class="case__title">Тонировка окон</h3>
									<div class="case__stats">
										<div class="case__stat"><span>Объект:</span> <strong>Окно ПВХ</strong></div>
										<div class="case__stat"><span>Район:</span> <strong>Северный</strong></div>
										<div class="case__stat"><span>Кол-во:</span> <strong>4 шт.</strong></div>
										<div class="case__stat"><span>Площадь:</span> <strong>17 м²</strong></div>
										<div class="case__stat"><span>Срок:</span> <strong>1 день</strong></div>
									</div>
									<div class="case__review _dark">
										<div class="case__review-header">Отзыв клиента</div>
										<p class="case__review-text">Заказывали тонировку окон в квартире, потому что летом было очень жарко и солнце сильно светило в комнату.</p>
									</div>
									<button type="button" class="button button_arrow button_outline button_primary js-case-open">Подробнее</button>
								</div>
							</div>

							<div class="swiper-slide case">
								<div class="case__images">
									<img style="display:block;" src="<?php echo get_template_directory_uri() . '/'; ?>img/Zerkalnaya_tonirovka_vitriny_posle_1afe04a743.png" alt="">
								</div>
								<div class="case__body">
									<h3 class="case__title">Зеркальная тонировка витрины</h3>
									<div class="case__stats">
										<div class="case__stat"><span>Объект:</span> <strong>Витрина</strong></div>
										<div class="case__stat"><span>Район:</span> <strong>Южный</strong></div>
										<div class="case__stat"><span>Кол-во:</span> <strong>2 шт.</strong></div>
										<div class="case__stat"><span>Площадь:</span> <strong>18 м²</strong></div>
										<div class="case__stat"><span>Срок:</span> <strong>1 день</strong></div>
									</div>
									<div class="case__review _dark">
										<div class="case__review-header">Отзыв клиента</div>
										<p class="case__review-text">Нужна была тонировка витрины магазина — чтобы с улицы не было видно внутрь, а изнутри обзор сохранялся.</p>
									</div>
									<button type="button" class="button button_arrow button_outline button_primary js-case-open">Подробнее</button>
								</div>
							</div>

							<div class="swiper-slide case">
								<div class="case__images">
									<img style="display:block;" src="<?php echo get_template_directory_uri() . '/'; ?>img/Plisse_i_tonirovka_v_kottedzhe_posle_611da9159b.png" alt="">
								</div>
								<div class="case__body">
									<h3 class="case__title">Зеркальный фасад</h3>
									<div class="case__stats">
										<div class="case__stat"><span>Объект:</span> <strong>Коттедж</strong></div>
										<div class="case__stat"><span>Район:</span> <strong>Западный</strong></div>
										<div class="case__stat"><span>Кол-во:</span> <strong>30+</strong></div>
										<div class="case__stat"><span>Площадь:</span> <strong>100+ м²</strong></div>
										<div class="case__stat"><span>Срок:</span> <strong>3 дня</strong></div>
									</div>
									<div class="case__review _dark">
										<div class="case__review-header">Отзыв клиента</div>
										<p class="case__review-text">Установили зеркальную тонировку на фасад офиса — результат превзошёл ожидания.</p>
									</div>
									<button type="button" class="button button_arrow button_outline button_primary js-case-open">Подробнее</button>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</section>
		<div class="why">
			<div class="why__container container">
				<h2 class="why__title title2">Почему мы?</h2>

				<ul class="why__grid" data-strapi="whyList">
					<li class="why__item">
						<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g clip-path="url(#clip0_266_4911)">
								<path
									d="M47.7254 9.5161L43.194 4.98459C43.0181 4.80879 42.7797 4.70996 42.531 4.70996C42.2824 4.70996 42.0439 4.80879 41.868 4.98459L24.9628 21.8898L21.7915 18.7185C19.3798 16.3067 16.1733 14.9786 12.7627 14.9786C9.35198 14.9786 6.14551 16.3067 3.73386 18.7185C-1.24462 23.697 -1.24462 31.7976 3.73386 36.7762C5.87003 38.9122 8.67952 40.2154 11.6798 40.4695L14.2259 43.0156C14.409 43.1987 14.649 43.2903 14.8889 43.2903C15.1288 43.2903 15.3688 43.1987 15.5519 43.0156L30.1572 28.4103C30.5233 28.0442 30.5233 27.4505 30.1572 27.0843L29.4259 26.353L45.6681 10.1108L46.3994 10.8422C46.7656 11.2082 47.3591 11.2084 47.7254 10.8422C48.0916 10.476 48.0916 9.88234 47.7254 9.5161ZM12.5202 29.3159L14.3313 27.5048L21.371 34.5445L19.5599 36.3556L12.5202 29.3159ZM22.6971 33.2185L19.877 30.3984C20.902 27.6409 20.232 24.4789 18.1315 22.3785C16.4307 20.6776 14.0873 19.8946 11.7023 20.2289C11.1894 20.301 10.8321 20.7749 10.904 21.2877C10.9761 21.8006 11.4509 22.1571 11.9629 22.086C13.7602 21.8333 15.5248 22.4238 16.8054 23.7045C18.1728 25.0719 18.7351 27.0365 18.3638 28.8852L14.9943 25.5157C14.6281 25.1497 14.0345 25.1497 13.6682 25.5157L10.531 28.6529C10.1649 29.019 10.1649 29.6127 10.531 29.979L13.9006 33.3485C12.0517 33.7198 10.0873 33.1573 8.71983 31.79C7.43914 30.5094 6.84919 28.7445 7.10132 26.9479C7.17332 26.4352 6.81591 25.9611 6.30303 25.8891C5.78987 25.818 5.31628 26.1745 5.24417 26.6874C4.90954 29.0722 5.69301 31.4153 7.39376 33.116C8.8436 34.5657 10.7987 35.334 12.7778 35.334C13.6662 35.334 14.5593 35.1791 15.4137 34.8616L18.2338 37.6817L14.8889 41.0266L12.7582 38.8958C12.5952 38.7329 12.3779 38.6356 12.1477 38.6227C9.47255 38.4724 6.95533 37.3458 5.05974 35.4501C0.81233 31.2028 0.81233 24.2918 5.05974 20.0444C7.11716 17.9869 9.85276 16.8538 12.7625 16.8538C15.6722 16.8538 18.4078 17.9869 20.4668 20.046L28.168 27.7474L22.6971 33.2185ZM28.1 25.027L26.2888 23.2158L42.531 6.97365L44.3421 8.78476L28.1 25.027Z"
									fill="white" />
								<path
									d="M8.05713 22.104H8.05648C7.53872 22.104 7.11914 22.5239 7.11914 23.0416C7.11914 23.5594 7.53929 23.9792 8.05713 23.9792C8.57498 23.9792 8.99475 23.5594 8.99475 23.0416C8.99475 22.5239 8.57489 22.104 8.05713 22.104Z"
									fill="white" />
							</g>
							<defs>
								<clipPath id="clip0_266_4911">
									<rect width="48" height="48" fill="white" />
								</clipPath>
							</defs>
						</svg>

						<span data-strapi-field="whyText">Бесплатный замер</span>
					</li>
					<li class="why__item">
						<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path
								d="M35.8361 37.9984C35.7791 37.5659 35.6841 37.2084 35.5454 36.9057C35.5437 36.9019 35.5419 36.8982 35.5402 36.8945C35.3741 36.5472 35.1852 36.3038 34.9458 36.1282C34.6772 35.9314 34.3719 35.8316 34.0381 35.8316H28.8474V6.61292C28.8474 6.29853 28.7668 6.01821 28.6081 5.78034C28.4316 5.51552 28.1518 5.32975 27.7528 5.21271C27.4766 5.12921 27.0974 5.07266 26.594 5.03986C26.1723 5.01232 25.6262 5 24.823 5C24.2296 5 23.7608 5 23.3873 5.0098C22.9964 5.02004 22.6745 5.04141 22.4344 5.07273C22.1587 5.10717 21.9305 5.15534 21.7368 5.21984C21.7318 5.22147 21.7269 5.22325 21.7219 5.22496C21.5168 5.29814 21.3448 5.38824 21.1975 5.49964L13.4344 10.5256C13.4274 10.5301 13.4206 10.5347 13.4138 10.5395C13.1425 10.7283 12.9405 10.881 12.777 11.0547C12.5611 11.2734 12.4022 11.5347 12.3045 11.8318C12.2065 12.0963 12.1448 12.4099 12.1212 12.7644C12.1011 13.0674 12.0908 13.4574 12.0908 13.9237C12.0908 14.6778 12.1215 15.2544 12.1848 15.6867C12.2644 16.2305 12.4311 16.631 12.6944 16.9107C12.6996 16.9162 12.7049 16.9216 12.7102 16.927C13.0361 17.2528 13.4656 17.3815 13.987 17.3096C13.9968 17.3082 14.0064 17.3067 14.0161 17.3049C14.3418 17.2468 14.7449 17.1017 15.2484 16.8613C15.2615 16.855 15.2744 16.8484 15.2871 16.8413L20.014 14.2334L20.0142 21.4351C20.0142 21.845 20.3465 22.1773 20.7564 22.1773C21.1662 22.1773 21.4986 21.8449 21.4986 21.4351L21.4983 12.9762C21.4983 12.7136 21.3596 12.4706 21.1335 12.3371C20.9073 12.2036 20.6275 12.1995 20.3976 12.3264L14.5895 15.5308C14.15 15.7395 13.9028 15.8149 13.7699 15.8408C13.7618 15.8418 13.7544 15.8425 13.7476 15.843C13.7216 15.7858 13.683 15.6737 13.6534 15.4716C13.6015 15.1163 13.5751 14.5954 13.5751 13.9235C13.5751 13.49 13.5842 13.1331 13.6022 12.8629C13.6201 12.594 13.6646 12.4306 13.6988 12.3408C13.7037 12.328 13.7082 12.3149 13.7124 12.3019C13.7394 12.217 13.7776 12.153 13.8361 12.0945C13.8427 12.088 13.8491 12.0813 13.8553 12.0745C13.9324 11.9915 14.0905 11.8769 14.2516 11.7646L22.0302 6.72855C22.0509 6.71512 22.0709 6.70072 22.0901 6.68536C22.1032 6.67489 22.1363 6.65352 22.2132 6.62546C22.3113 6.59362 22.4476 6.56676 22.6223 6.54486C22.8157 6.51963 23.0863 6.50234 23.4261 6.49343C23.7801 6.48438 24.2404 6.48438 24.823 6.48438C25.5926 6.48438 26.109 6.49566 26.4973 6.52104C27.0026 6.55399 27.2325 6.60602 27.3245 6.63393C27.3273 6.63482 27.3301 6.63556 27.3329 6.63645C27.3438 6.63964 27.3538 6.64268 27.363 6.64565V36.5737C27.363 36.9835 27.6953 37.3159 28.1051 37.3159H34.038C34.0484 37.3159 34.0541 37.3168 34.0548 37.3169C34.056 37.3174 34.0607 37.3198 34.0681 37.3253C34.0701 37.3268 34.1183 37.3633 34.1984 37.5293C34.2722 37.6926 34.3281 37.9155 34.3641 38.1896C34.4051 38.5095 34.425 38.9231 34.425 39.454C34.425 39.936 34.399 40.3446 34.348 40.6683C34.2879 41.0485 34.2225 41.2341 34.1781 41.3228C34.1722 41.3347 34.1665 41.3468 34.1612 41.359C34.115 41.4649 34.0743 41.5037 34.0748 41.5039C34.0718 41.506 34.0689 41.508 34.066 41.5101C34.0603 41.5142 34.0585 41.5154 34.0477 41.5154H13.9995C13.9974 41.5141 13.9948 41.5124 13.9916 41.5102C13.9818 41.4995 13.9418 41.4527 13.8853 41.3346C13.8834 41.3307 13.8816 41.3269 13.8796 41.3231C13.8352 41.2342 13.7696 41.0484 13.7096 40.6683C13.6585 40.3445 13.6325 39.936 13.6325 39.454C13.6325 38.9232 13.6525 38.5096 13.6932 38.192C13.7296 37.9155 13.7855 37.6926 13.8592 37.5293C13.9278 37.3872 13.9768 37.3321 13.9935 37.3159H20.7562C21.1661 37.3159 21.4983 36.9835 21.4983 36.5737V28.1149C21.4983 27.7051 21.1661 27.3727 20.7562 27.3727C20.3462 27.3727 20.014 27.7051 20.014 28.1149V35.8316H13.9812C13.6386 35.8316 13.3246 35.9421 13.0721 36.1515C12.855 36.3252 12.6734 36.5684 12.5174 36.8947C12.5157 36.8984 12.5139 36.902 12.5122 36.9058C12.3735 37.2085 12.2784 37.566 12.2212 38.0008C12.1714 38.3894 12.1482 38.8512 12.1482 39.4541C12.1482 40.0212 12.1794 40.4942 12.2434 40.8999C12.3169 41.365 12.414 41.7086 12.5488 41.9808C12.7106 42.3173 12.9018 42.5597 13.1331 42.7213C13.3902 42.9037 13.6834 43 13.9813 43H34.0478C34.3644 43 34.6674 42.9037 34.9245 42.7213C35.1673 42.5518 35.3709 42.292 35.5146 41.9688C35.6464 41.6987 35.7419 41.3583 35.8142 40.9C35.8782 40.4942 35.9094 40.0213 35.9094 39.4541C35.9094 38.8511 35.8862 38.3893 35.8361 37.9984Z"
								fill="white" />
							<path
								d="M20.7571 25.5171C21.167 25.5171 21.4992 25.1847 21.4992 24.7749C21.4992 24.3651 21.167 24.0327 20.7571 24.0327H20.7565C20.3466 24.0327 20.0146 24.3651 20.0146 24.7749C20.0146 25.1847 20.3471 25.5171 20.7571 25.5171Z"
								fill="white" />
						</svg>

						<span data-strapi-field="whyText">Монтаж за 1 день</span>
					</li>
					<li class="why__item">
						<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path
								d="M30.1875 37.5938C34.323 37.5938 37.6875 40.9583 37.6875 45.0938C37.6875 45.6114 38.1073 46.0312 38.625 46.0312C39.1427 46.0312 39.5625 45.6114 39.5625 45.0938C39.5625 40.9583 42.927 37.5938 47.0625 37.5938C47.5802 37.5938 48 37.1739 48 36.6562C48 36.1386 47.5802 35.7188 47.0625 35.7188C42.927 35.7188 39.5625 32.3542 39.5625 28.2188C39.5625 27.7011 39.1427 27.2812 38.625 27.2812C38.1073 27.2812 37.6875 27.7011 37.6875 28.2188C37.6875 32.3542 34.323 35.7188 30.1875 35.7188C29.6698 35.7188 29.25 36.1386 29.25 36.6562C29.25 37.1739 29.6698 37.5938 30.1875 37.5938ZM38.625 32.3035C39.5452 34.1967 41.0844 35.7359 42.9777 36.6562C41.0845 37.5765 39.5453 39.1157 38.625 41.009C37.7048 39.1158 36.1656 37.5766 34.2723 36.6562C36.1656 35.736 37.7048 34.1968 38.625 32.3035Z"
								fill="white" />
							<path
								d="M0.9375 9.46875C3.52219 9.46875 5.625 11.5716 5.625 14.1562C5.625 14.6739 6.04472 15.0938 6.5625 15.0938C7.08028 15.0938 7.5 14.6739 7.5 14.1562C7.5 11.5716 9.60281 9.46875 12.1875 9.46875C12.7053 9.46875 13.125 9.04894 13.125 8.53125C13.125 8.01356 12.7053 7.59375 12.1875 7.59375C9.60281 7.59375 7.5 5.49094 7.5 2.90625C7.5 2.38856 7.08028 1.96875 6.5625 1.96875C6.04472 1.96875 5.625 2.38856 5.625 2.90625C5.625 5.49094 3.52219 7.59375 0.9375 7.59375C0.419719 7.59375 0 8.01356 0 8.53125C0 9.04894 0.419719 9.46875 0.9375 9.46875ZM6.5625 6.2835C7.11684 7.20319 7.89056 7.977 8.81016 8.53125C7.89047 9.0855 7.11675 9.85931 6.5625 10.779C6.00816 9.85931 5.23444 9.0855 4.31484 8.53125C5.23444 7.977 6.00816 7.20319 6.5625 6.2835Z"
								fill="white" />
							<path
								d="M26.1562 28.5C26.674 28.5 27.0938 28.0803 27.0938 27.5625C27.0938 27.0447 26.674 26.625 26.1562 26.625C25.6385 26.625 25.2188 27.0447 25.2188 27.5625C25.2188 28.0803 25.6385 28.5 26.1562 28.5Z"
								fill="white" />
							<path
								d="M28.6573 25.4244C28.9214 25.8697 29.4968 26.0165 29.942 25.7522C32.3905 24.2992 35.1985 23.5312 38.0625 23.5312C38.5802 23.5312 39 23.1114 39 22.5938C39 22.0761 38.5802 21.6562 38.0625 21.6562C29.2746 21.6562 22.125 14.5067 22.125 5.71875C22.125 5.20106 21.7053 4.78125 21.1875 4.78125C20.6697 4.78125 20.25 5.20106 20.25 5.71875C20.25 14.5067 13.1004 21.6562 4.3125 21.6562C3.79472 21.6562 3.375 22.0761 3.375 22.5938C3.375 23.1114 3.79472 23.5312 4.3125 23.5312C13.1004 23.5312 20.25 30.6808 20.25 39.4688C20.25 39.9864 20.6697 40.4062 21.1875 40.4062C21.7053 40.4062 22.125 39.9864 22.125 39.4688C22.125 36.6048 22.893 33.7968 24.3459 31.3482C24.6101 30.9029 24.4634 30.3278 24.0182 30.0636C23.5726 29.7991 22.9976 29.9461 22.7335 30.3913C22.0994 31.4599 21.5821 32.5893 21.1868 33.7598C19.41 28.5215 15.2581 24.3701 10.0195 22.5938C15.2587 20.8172 19.4109 16.6649 21.1875 11.4258C22.9639 16.6643 27.1152 20.8162 32.3535 22.5931C31.183 22.9883 30.0536 23.5057 28.985 24.1398C28.5398 24.4041 28.393 24.9791 28.6573 25.4244Z"
								fill="white" />
						</svg>

						<span data-strapi-field="whyText">Чисто и без пузырей</span>
					</li>
					<li class="why__item">
						<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g clip-path="url(#clip0_266_4982)">
								<path
									d="M8.0625 24C8.0625 23.4825 7.64246 23.0625 7.125 23.0625C6.60754 23.0625 6.1875 23.4825 6.1875 24C6.1875 24.5175 6.60754 24.9375 7.125 24.9375C7.64246 24.9375 8.0625 24.5175 8.0625 24Z"
									fill="white" />
								<path
									d="M23.9999 6.1875C15.5499 6.1875 8.42347 12.1194 6.62501 20.0654C6.51039 20.5704 6.82716 21.0725 7.33216 21.1868C7.83717 21.3007 8.33924 20.9846 8.4535 20.4796C10.0824 13.2847 16.6204 8.0625 23.9999 8.0625C32.7879 8.0625 39.9374 15.212 39.9374 24C39.9374 32.788 32.7879 39.9375 23.9999 39.9375C16.6204 39.9375 10.0824 34.7153 8.4535 27.5204C8.33924 27.0154 7.8379 26.6986 7.33216 26.8132C6.82716 26.9275 6.51039 27.4296 6.62501 27.9346C8.42494 35.8861 15.5562 41.8125 23.9999 41.8125C33.8217 41.8125 41.8124 33.8218 41.8124 24C41.8124 14.1782 33.8217 6.1875 23.9999 6.1875Z"
									fill="white" />
								<path
									d="M24 0C11.1075 0 0 11.0365 0 24C0 36.9272 11.0735 48 24 48C36.8925 48 48 36.9635 48 24C48 11.0728 36.9265 0 24 0ZM24 46.125C12.2139 46.125 1.875 35.7861 1.875 24C1.875 12.2139 12.2139 1.875 24 1.875C35.7861 1.875 46.125 12.2139 46.125 24C46.125 35.7861 35.7861 46.125 24 46.125Z"
									fill="white" />
								<path
									d="M16.5 26.8125C15.9822 26.8125 15.5625 27.2322 15.5625 27.75C15.5625 28.2678 15.9822 28.6875 16.5 28.6875H17.4375V35.25C17.4375 35.7678 17.8572 36.1875 18.375 36.1875C18.8928 36.1875 19.3125 35.7678 19.3125 35.25V28.6875H25.875C26.3928 28.6875 26.8125 28.2678 26.8125 27.75C26.8125 27.2322 26.3928 26.8125 25.875 26.8125H19.3125V24.9375H26.8125C28.3143 24.9375 29.7268 24.3523 30.7896 23.2896C31.8523 22.2268 32.4375 20.8143 32.4375 19.3125C32.4375 16.2107 29.9143 13.6875 26.8125 13.6875H18.375C17.8572 13.6875 17.4375 14.1072 17.4375 14.625V23.0625H16.5C15.9822 23.0625 15.5625 23.4822 15.5625 24C15.5625 24.5178 15.9822 24.9375 16.5 24.9375H17.4375V26.8125H16.5ZM19.3125 15.5625H26.8125C28.8801 15.5625 30.5625 17.2449 30.5625 19.3125C30.5625 20.3137 30.1721 21.2552 29.4635 21.9635C28.7549 22.6721 27.8137 23.0625 26.8125 23.0625H19.3125V15.5625Z"
									fill="white" />
							</g>
							<defs>
								<clipPath id="clip0_266_4982">
									<rect width="48" height="48" fill="white" />
								</clipPath>
							</defs>
						</svg>

						<span data-strapi-field="whyText">Без предоплаты</span>
					</li>
					<li class="why__item">
						<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g clip-path="url(#clip0_266_4988)">
								<path
									d="M42.0005 8.71875C42.5183 8.71875 42.938 8.29903 42.938 7.78125V2.8125C42.938 1.26169 41.6763 0 40.1255 0H2.81299C1.26218 0 0.000488281 1.26169 0.000488281 2.8125V45.1875C0.000488281 46.7383 1.26218 48 2.81299 48H40.1255C41.6763 48 42.938 46.7383 42.938 45.1875V42.5625C42.938 42.0447 42.5183 41.625 42.0005 41.625C41.4827 41.625 41.063 42.0447 41.063 42.5625V45.1875C41.063 45.7044 40.6424 46.125 40.1255 46.125H2.81299C2.29605 46.125 1.87549 45.7044 1.87549 45.1875V2.8125C1.87549 2.29556 2.29605 1.875 2.81299 1.875H40.1255C40.6424 1.875 41.063 2.29556 41.063 2.8125V7.78125C41.063 8.29903 41.4827 8.71875 42.0005 8.71875Z"
									fill="white" />
								<path
									d="M37.5011 4.5H5.4375C4.91972 4.5 4.5 4.91972 4.5 5.4375V25.0312C4.5 25.549 4.91972 25.9688 5.4375 25.9688C5.95528 25.9688 6.375 25.549 6.375 25.0312V6.375H36.5636V7.875C36.5636 8.39278 36.9834 8.8125 37.5011 8.8125C38.0189 8.8125 38.4386 8.39278 38.4386 7.875V5.4375C38.4386 4.91972 38.0189 4.5 37.5011 4.5Z"
									fill="white" />
								<path
									d="M6.09982 27.8372C5.92545 27.6628 5.68451 27.5625 5.43701 27.5625C5.19045 27.5625 4.94857 27.6628 4.7742 27.8372C4.59982 28.0116 4.49951 28.2534 4.49951 28.5C4.49951 28.7466 4.59982 28.9884 4.7742 29.1628C4.94857 29.3372 5.19045 29.4375 5.43701 29.4375C5.68451 29.4375 5.92545 29.3372 6.09982 29.1628C6.27514 28.9884 6.37451 28.7466 6.37451 28.5C6.37451 28.2534 6.27514 28.0116 6.09982 27.8372Z"
									fill="white" />
								<path
									d="M37.5011 39.5625C36.9833 39.5625 36.5636 39.9822 36.5636 40.5V41.625H6.375V32.1094C6.375 31.5916 5.95528 31.1719 5.4375 31.1719C4.91972 31.1719 4.5 31.5916 4.5 32.1094V42.5625C4.5 43.0803 4.91972 43.5 5.4375 43.5H37.5011C38.0189 43.5 38.4386 43.0803 38.4386 42.5625V40.5C38.4386 39.9822 38.0189 39.5625 37.5011 39.5625Z"
									fill="white" />
								<path
									d="M29.0539 33.1252C28.6878 32.7591 28.0943 32.7591 27.7281 33.1251L25.8752 34.9781L24.7235 33.8263C23.9963 33.0992 22.8132 33.0992 22.086 33.8263L21.3366 34.5757C20.9705 34.9418 20.9705 35.5355 21.3366 35.9016C21.7027 36.2677 22.2963 36.2677 22.6625 35.9016L23.4048 35.1593L24.5565 36.3111C24.9201 36.6747 25.3976 36.8565 25.8752 36.8565C26.3528 36.8565 26.8303 36.6747 27.1939 36.3111L29.0539 34.4511C29.42 34.0851 29.42 33.4914 29.0539 33.1252Z"
									fill="white" />
								<path
									d="M47.5686 19.6672C47.9817 19.0227 48.1051 18.2288 47.9069 17.4893C47.7087 16.7498 47.2051 16.124 46.5249 15.7725C46.23 15.62 46.0494 15.3073 46.0649 14.9757C46.1004 14.2109 45.8104 13.4618 45.2691 12.9204C44.7278 12.3791 43.9789 12.0885 43.2138 12.1245C42.8806 12.1407 42.5694 11.9594 42.417 11.6645C42.0654 10.9845 41.4397 10.4807 40.7002 10.2825C39.9604 10.0843 39.1668 10.2077 38.5224 10.6209C38.2429 10.8001 37.8818 10.8 37.6024 10.6209C36.9578 10.2076 36.1642 10.0844 35.4246 10.2825C34.6851 10.4807 34.0593 10.9845 33.7077 11.6645C33.5553 11.9595 33.2417 12.1395 32.9109 12.1245C32.1458 12.0888 31.3971 12.3791 30.8558 12.9204C30.3143 13.4618 30.0243 14.2109 30.0598 14.9756C30.0753 15.3073 29.8946 15.62 29.5998 15.7725C28.9197 16.124 28.416 16.7497 28.2178 17.4893C28.1232 17.8421 28.1027 18.2072 28.1512 18.5626H11.7918C11.274 18.5626 10.8543 18.9824 10.8543 19.5001C10.8543 20.0179 11.274 20.4376 11.7918 20.4376H28.6301C28.61 20.4891 28.5866 20.5396 28.5561 20.5873C28.1429 21.2318 28.0195 22.0257 28.2177 22.7652C28.2449 22.8667 28.2784 22.9659 28.3168 23.0626H11.7915C11.2737 23.0626 10.854 23.4824 10.854 24.0001C10.854 24.5179 11.2737 24.9376 11.7915 24.9376H30.0038C30.0446 25.0448 30.0651 25.1604 30.0595 25.2788C30.024 26.0436 30.3141 26.7927 30.8555 27.3341C31.3968 27.8754 32.1456 28.166 32.9107 28.1299C33.2419 28.1137 33.555 28.295 33.7074 28.59C33.82 28.8078 33.9611 29.0072 34.1247 29.1847V37.9403C34.1247 38.319 34.3526 38.6606 34.7023 38.806C35.0519 38.9514 35.4548 38.8721 35.7234 38.6049L38.0622 36.2783L40.401 38.6049C40.5803 38.7832 40.8192 38.8778 41.0624 38.8778C41.1835 38.8778 41.3058 38.8543 41.4221 38.8059C41.7718 38.6605 41.9997 38.319 41.9997 37.9402V29.1846C42.1633 29.0072 42.3044 28.8077 42.417 28.5899C42.5694 28.2949 42.8826 28.1147 43.2138 28.1298C43.9794 28.166 44.7277 27.8754 45.269 27.334C45.8104 26.7926 46.1004 26.0435 46.0649 25.2787C46.0494 24.9471 46.2301 24.6344 46.5249 24.4819C47.205 24.1304 47.7087 23.5047 47.9069 22.7651C48.1051 22.0255 47.9817 21.2317 47.5686 20.5871C47.3893 20.3078 47.3893 19.9467 47.5686 19.6672ZM40.1247 35.6853L38.7233 34.2913C38.3576 33.9274 37.7667 33.9274 37.401 34.2913L35.9997 35.6853V30.0611C36.5606 30.0875 37.1228 29.9409 37.6023 29.6336C37.8818 29.4543 38.2429 29.4544 38.5223 29.6336C38.965 29.9175 39.4782 30.0645 39.996 30.0645C40.0389 30.0645 40.0818 30.0624 40.1247 30.0603V35.6853ZM46.0958 22.2799C46.0329 22.5144 45.8795 22.705 45.6638 22.8165C44.7203 23.3042 44.1425 24.3049 44.1919 25.366C44.2032 25.6085 44.1148 25.8366 43.9432 26.0084C43.7715 26.18 43.5434 26.2681 43.3009 26.2571C42.2393 26.208 41.2391 26.7855 40.7514 27.729C40.6399 27.9448 40.4493 28.0981 40.2147 28.1609C39.9804 28.2237 39.7385 28.1863 39.5342 28.0552C39.087 27.7685 38.5747 27.6253 38.0621 27.6253C37.5498 27.6253 37.0373 27.7686 36.5902 28.0552C36.3858 28.1862 36.144 28.2237 35.9095 28.1609C35.675 28.0981 35.4845 27.9447 35.3729 27.729C34.8851 26.7855 33.8852 26.2075 32.8234 26.2571C32.5814 26.2682 32.3528 26.18 32.1811 26.0084C32.0093 25.8366 31.921 25.6085 31.9324 25.3659C31.9672 24.617 31.6884 23.8991 31.1903 23.3695C31.1757 23.3535 31.1608 23.3377 31.1451 23.3227C30.9473 23.1222 30.718 22.9497 30.4604 22.8165C30.2448 22.705 30.0914 22.5145 30.0286 22.2799C29.9658 22.0454 30.0033 21.8036 30.1343 21.5993C30.7076 20.7051 30.7076 19.5495 30.1343 18.6554C30.0034 18.451 29.9658 18.2092 30.0286 17.9746C30.0914 17.7402 30.2449 17.5496 30.4605 17.4381C31.404 16.9503 31.9818 15.9496 31.9325 14.8886C31.9211 14.646 32.0095 14.418 32.1812 14.2462C32.3528 14.0745 32.5814 13.9863 32.8235 13.9975C33.8852 14.0467 34.8853 13.4691 35.373 12.5255C35.4845 12.3098 35.6751 12.1564 35.9096 12.0936C36.1441 12.0309 36.3859 12.0683 36.5902 12.1994C37.4844 12.7727 38.6401 12.7727 39.5341 12.1994C39.7385 12.0684 39.9802 12.0307 40.2147 12.0936C40.4493 12.1564 40.6398 12.3099 40.7514 12.5255C41.2391 13.469 42.2397 14.047 43.3009 13.9975C43.5435 13.9864 43.7715 14.0745 43.9432 14.2462C44.1149 14.418 44.2032 14.646 44.1919 14.8886C44.1426 15.9495 44.7203 16.9503 45.6639 17.4381C45.8796 17.5496 46.0329 17.7401 46.0958 17.9746C46.1586 18.2092 46.1211 18.451 45.99 18.6553C45.4167 19.5495 45.4167 20.705 45.99 21.5992C46.1211 21.8036 46.1587 22.0454 46.0958 22.2799Z"
									fill="white" />
								<path
									d="M42.5208 17.5768C42.1547 17.2107 41.5611 17.2107 41.195 17.5768L38.0833 20.6886L36.8446 19.4498C36.4785 19.0838 35.8849 19.0838 35.5187 19.4498C35.1526 19.8159 35.1526 20.4096 35.5187 20.7758L37.4203 22.6774C37.6034 22.8605 37.8433 22.952 38.0832 22.952C38.3231 22.952 38.5631 22.8605 38.7461 22.6774L42.5208 18.9027C42.8869 18.5366 42.8869 17.943 42.5208 17.5768Z"
									fill="white" />
								<path
									d="M11.4446 11.3372C11.2702 11.1628 11.0283 11.0625 10.7817 11.0625C10.5352 11.0625 10.2933 11.1628 10.1189 11.3372C9.94455 11.5116 9.84424 11.7534 9.84424 12C9.84424 12.2466 9.94455 12.4884 10.1189 12.6628C10.2933 12.8372 10.5352 12.9375 10.7817 12.9375C11.0283 12.9375 11.2702 12.8372 11.4446 12.6628C11.6189 12.4884 11.7192 12.2466 11.7192 12C11.7192 11.7534 11.6189 11.5116 11.4446 11.3372Z"
									fill="white" />
								<path
									d="M18.8433 11.0625H14.2808C13.763 11.0625 13.3433 11.4822 13.3433 12C13.3433 12.5178 13.763 12.9375 14.2808 12.9375H18.8433C19.3611 12.9375 19.7808 12.5178 19.7808 12C19.7808 11.4822 19.3611 11.0625 18.8433 11.0625Z"
									fill="white" />
								<path
									d="M28.391 27.5625H17.6733C17.1556 27.5625 16.7358 27.9822 16.7358 28.5C16.7358 29.0178 17.1556 29.4375 17.6733 29.4375H28.3909C28.9087 29.4375 29.3284 29.0178 29.3284 28.5C29.3284 27.9822 28.9088 27.5625 28.391 27.5625Z"
									fill="white" />
							</g>
							<defs>
								<clipPath id="clip0_266_4988">
									<rect width="48" height="48" fill="white" />
								</clipPath>
							</defs>
						</svg>

						<span data-strapi-field="whyText">Сертифицированные материалы</span>
					</li>
					<li class="why__item">
						<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path
								d="M24 48C23.9407 48 23.8813 47.9945 23.8228 47.9832C18.1351 46.8893 12.9712 43.8278 9.28235 39.3622C5.59387 34.8966 3.5625 29.2474 3.5625 23.4554V7.04736C3.5625 6.63757 3.82874 6.27502 4.21985 6.15271L23.6902 0.0527344C23.7887 0.0183105 23.8967 0.00219727 24 0H24.0011C24.1073 0 24.2117 0.0183105 24.3102 0.0527344L43.7802 6.15271C44.1713 6.27539 44.4375 6.63757 44.4375 7.04736V23.4554C44.4375 29.2474 42.4061 34.8966 38.7173 39.3622C35.0288 43.8278 29.8649 46.8893 24.1772 47.9832C24.1187 47.9945 24.0593 48 24 48ZM5.4375 7.73584V23.4554C5.4375 34.4528 13.233 43.9501 24 46.1071C34.767 43.9501 42.5621 34.4528 42.5621 23.4554V7.73584L24 1.92041L5.4375 7.73584Z"
								fill="white" />
							<path
								d="M24 42.626C23.9238 42.626 23.8477 42.6168 23.7737 42.5985C19.541 41.5453 15.7218 39.0668 13.0188 35.6196C10.3063 32.1597 8.8125 27.8398 8.8125 23.4556V10.9041C8.8125 10.4943 9.07874 10.1321 9.46948 10.0098L23.7195 5.54529C23.9019 5.48816 24.0978 5.48816 24.2802 5.54529L38.5302 10.0098C38.9209 10.1321 39.1871 10.4943 39.1871 10.9041V23.4556C39.1871 26.6603 38.3932 29.8503 36.8914 32.6808C36.6486 33.1382 36.0813 33.3118 35.6239 33.0693C35.1665 32.8265 34.9926 32.2593 35.235 31.8019C36.594 29.2413 37.3121 26.3552 37.3121 23.4556V11.5929L23.9996 7.42212L10.6875 11.5929V23.4556C10.6875 31.5939 16.1499 38.6603 23.9996 40.7209C26.1804 40.1486 28.2067 39.1799 30.026 37.84C30.4427 37.5331 31.0298 37.6221 31.3367 38.0388C31.6439 38.4556 31.5549 39.0426 31.1378 39.3495C29.0574 40.8821 26.7319 41.9749 24.226 42.5985C24.152 42.6168 24.0758 42.626 24 42.626Z"
								fill="white" />
							<path
								d="M22.2975 31.0555C22.0573 31.0555 21.8177 30.964 21.6346 30.7809L15.3567 24.5029C14.9905 24.1371 14.9905 23.5434 15.3567 23.1772L18.5387 19.9952C18.7145 19.8194 18.9529 19.7206 19.2015 19.7206C19.4502 19.7206 19.6886 19.8194 19.8644 19.9952L22.2975 22.4283L28.136 16.5895C28.5022 16.2236 29.0958 16.2233 29.462 16.5895L32.644 19.7715C32.8198 19.9473 32.9187 20.1857 32.9187 20.4343C32.9187 20.683 32.8198 20.9214 32.644 21.0972L22.9603 30.7809C22.7772 30.964 22.5374 31.0555 22.2975 31.0555ZM17.3452 23.8401L22.2975 28.792L30.6552 20.4343L28.7988 18.5784L22.9603 24.4172C22.7845 24.593 22.5461 24.6915 22.2975 24.6915C22.0488 24.6915 21.8104 24.593 21.6346 24.4172L19.2015 21.9841L17.3452 23.8401Z"
								fill="white" />
							<path
								d="M33.6768 36.666C33.4303 36.666 33.1882 36.5664 33.0139 36.3914C32.8396 36.217 32.7393 35.975 32.7393 35.7285C32.7393 35.4821 32.8396 35.24 33.0139 35.0657C33.1882 34.8914 33.4303 34.791 33.6768 34.791C33.9232 34.791 34.1653 34.8914 34.3396 35.0657C34.5139 35.24 34.6143 35.4821 34.6143 35.7285C34.6143 35.975 34.5139 36.217 34.3396 36.3914C34.1653 36.5664 33.9232 36.666 33.6768 36.666Z"
								fill="white" />
						</svg>

						<span data-strapi-field="whyText">Гарантия 3–5 лет</span>
					</li>
				</ul>
			</div>
		</div>


		<section class="blog faq">
			<div class="blog__container container">
				<h2 class="blog__title title2">FAQ</h2>
				<div class="faq__list" data-strapi="faqList">
					<details class="faq__item" data-strapi-template="faqItem">
						<summary class="faq__head">
							<span class="faq__icon" aria-hidden="true"></span>
							<span class="faq__title">Затемнение/светопропускание</span>
						</summary>
						<div class="faq__body-wrap">
							<div class="faq__body">
								<p class="faq__text">Светопропускание (VLT) показывает, сколько процентов видимого света проходит через плёнку. Чем ниже значение — тем темнее плёнка и лучше затемнение. Подбираем пленку под ваши задачи: от лёгкой тонировки до полного затемнения.</p>
							</div>
						</div>
					</details>
					<details class="faq__item" data-strapi-template="faqItem">
						<summary class="faq__head">
							<span class="faq__icon" aria-hidden="true"></span>
							<span class="faq__title">Односторонняя видимость день/ночь</span>
						</summary>
						<div class="faq__body-wrap">
							<div class="faq__body">
								<p class="faq__text">Зеркальные и односторонние плёнки днём снаружи работают как зеркало (с улицы не видно внутрь), изнутри — прозрачно. Ночью при включённом свете видимость может измениться: с улицы станет заметнее освещение. Для приватности ночью лучше дополнять шторами или жалюзи.</p>
							</div>
						</div>
					</details>
					<details class="faq__item" data-strapi-template="faqItem">
						<summary class="faq__head">
							<span class="faq__icon" aria-hidden="true"></span>
							<span class="faq__title">Насколько снижается жара (TSER)</span>
						</summary>
						<div class="faq__body-wrap">
							<div class="faq__body">
								<p class="faq__text">TSER — доля солнечной энергии, которую плёнка отражает или поглощает. Атермальные и солнцезащитные плёнки снижают нагрев на 30–60% и более в зависимости от типа. Это уменьшает нагрузку на кондиционер и повышает комфорт в помещении.</p>
							</div>
						</div>
					</details>
					<details class="faq__item" data-strapi-template="faqItem">
						<summary class="faq__head">
							<span class="faq__icon" aria-hidden="true"></span>
							<span class="faq__title">Можно ли зимой</span>
						</summary>
						<div class="faq__body-wrap">
							<div class="faq__body">
								<p class="faq__text">Да. Современные тонировочные плёнки монтируются при температуре от +5 °C (при правильной подготовке — до 0 °C). Зимой работаем с обогревом или в отапливаемых помещениях. Атермальные плёнки также помогают сохранять тепло зимой.</p>
							</div>
						</div>
					</details>
					<details class="faq__item" data-strapi-template="faqItem">
						<summary class="faq__head">
							<span class="faq__icon" aria-hidden="true"></span>
							<span class="faq__title">Срок службы/уход</span>
						</summary>
						<div class="faq__body-wrap">
							<div class="faq__body">
								<p class="faq__text">Качественная плёнка служит 10–15 лет и дольше при правильном уходе. Достаточно мыть стекло мягкой губкой и водой без абразивов и агрессивной химии. Избегайте острых предметов и царапин — тогда внешний вид и свойства сохранятся.</p>
							</div>
						</div>
					</details>
					<details class="faq__item" data-strapi-template="faqItem">
						<summary class="faq__head">
							<span class="faq__icon" aria-hidden="true"></span>
							<span class="faq__title">Гарантия</span>
						</summary>
						<div class="faq__body-wrap">
							<div class="faq__body">
								<p class="faq__text">Даём гарантию 12 месяцев на работы и материалы. Она распространяется на отслоение, пузыри и дефекты монтажа при соблюдении правил эксплуатации. Подробности уточняйте в договоре.</p>
							</div>
						</div>
					</details>
					<details class="faq__item" data-strapi-template="faqItem">
						<summary class="faq__head">
							<span class="faq__icon" aria-hidden="true"></span>
							<span class="faq__title">Что влияет на цену</span>
						</summary>
						<div class="faq__body-wrap">
							<div class="faq__body">
								<p class="faq__text">На итоговую цену влияют: тип и марка плёнки, площадь остекления, сложность доступа (высота, леса), дополнительные работы (демонтаж жалюзи, плёнка на двери). Выезд замерщика в Москве — бесплатно, точный расчёт после замера.</p>
							</div>
						</div>
					</details>
					<details class="faq__item" data-strapi-template="faqItem">
						<summary class="faq__head">
							<span class="faq__icon" aria-hidden="true"></span>
							<span class="faq__title">Сроки работ</span>
						</summary>
						<div class="faq__body-wrap">
							<div class="faq__body">
								<p class="faq__text">Небольшие объекты (квартира, офис) — обычно 1–2 дня. Крупные объекты и нестандартные плёнки — по индивидуальному графику. Замер в день обращения или на следующий день; монтаж согласуется после расчёта сметы.</p>
							</div>
						</div>
					</details>
				</div>
			</div>
		</section>
		<section class="geo" id="contacts">
			<div class="container">
				<h2 class="geo__title title2">Контакты и гео</h2>
			</div>

			<div class="geo__wrapper">
				<div class="geo__inner">
					<div class="geo__card">
						<ul class="geo__list" data-strapi="geoInfo">
							<li class="geo__item">
								<span class="geo__icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
										<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
										<circle cx="12" cy="10" r="3" />
									</svg></span>
								<span class="geo__text">г. Москва, ул. Никольская, д.29</span>
							</li>
							<li class="geo__item">
								<span class="geo__icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
										<circle cx="12" cy="12" r="10" />
										<polyline points="12 6 12 12 16 14" />
									</svg></span>
								<span class="geo__text">Ежедневно с 9:00 до 20:00</span>
							</li>
							<li class="geo__item">
								<span class="geo__icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
										<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
									</svg></span>
								<span class="geo__text"><a href="tel:89870915171">8&nbsp;(987)&nbsp;091&nbsp;51&nbsp;71</a></span>
							</li>
							<li class="geo__item">
								<span class="geo__icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
										<path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
									</svg></span>
								<span class="geo__text"><a href="https://t.me/tg_id">Telegram: @tg_id</a></span>
							</li>
						</ul>

						<a href="#cta" class="geo__button button" data-strapi="geoCallButton">
							Позвоните мне <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
								xmlns="http://www.w3.org/2000/svg">
								<path
									d="M12 24C5.383 24 0 18.617 0 12C0 5.383 5.383 0 12 0C18.617 0 24 5.383 24 12C24 18.617 18.617 24 12 24ZM12 1C5.935 1 1 5.935 1 12C1 18.065 5.935 23 12 23C18.065 23 23 18.065 23 12C23 5.935 18.065 1 12 1Z"
									fill="#0096D9" />
								<path
									d="M15.404 18.9786C10.931 18.9786 5 13.0466 5 8.57363C5 7.60963 5.365 6.71462 6.027 6.05262L6.702 5.46363C7.308 4.85263 8.479 4.83062 9.135 5.48662L10.261 6.94563C10.547 7.22463 10.728 7.66063 10.728 8.12563C10.728 8.59063 10.547 9.02663 10.218 9.35463L9.519 10.2376C10.396 12.2596 11.779 13.6466 13.735 14.4626L14.645 13.7376C15.323 13.0826 16.41 13.0876 17.082 13.7586L18.443 14.7986C19.17 15.5196 19.17 16.6226 18.492 17.2996L17.949 17.9246C17.264 18.6126 16.369 18.9766 15.405 18.9766L15.404 18.9786ZM7.905 5.97863C7.709 5.97863 7.523 6.05563 7.384 6.19463L6.709 6.78362C6.261 7.23263 6 7.87663 6 8.57363C6 12.7246 11.831 17.9786 15.404 17.9786C16.1 17.9786 16.745 17.7176 17.217 17.2446L17.76 16.6196C18.072 16.3076 18.071 15.8386 17.783 15.5506L16.422 14.5106C16.085 14.1796 15.616 14.1796 15.329 14.4676L13.905 15.6046L13.638 15.5026C11.216 14.5776 9.48 12.8426 8.478 10.3456L8.37 10.0756L9.472 8.68963C9.65 8.50763 9.727 8.32263 9.727 8.12563C9.727 7.92863 9.65 7.74362 9.51 7.60462L8.384 6.14562C8.287 6.05462 8.102 5.97863 7.905 5.97863Z"
									fill="#0096D9" />
							</svg>

						</a>
					</div>
					<div class="geo__map">
						<iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A0fc18ce58211c21b49973611d18a1ba845e075cc79f19d94eabcc019050a5024&amp;source=constructor" width="100%" height="600" allowfullscreen="" referrerpolicy="no-referrer-when-downgrade" title="Яндекс.Карта"></iframe>
					</div>
				</div>
			</div>
		</section>
		<section class="cta" id="cta">
			<div class="container">
				<div class="cta__container">
					<div class="cta__info">
						<h2 class="cta__title title2" data-strapi="ctaTitle">Нужен расчёт<br> или замер сегодня?</h2>
						<p class="cta__subtitle" data-strapi="ctaSubtitle">Приедем в удобное время, предложим 2–3 решения и точную смету.</p>
						<div class="cta__objects">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/cta.png" alt="" class="cta__image" data-strapi="ctaImage">
						</div>
					</div>

					<form class="cta__form" novalidate>
						<div class="input">
							<label class="input__label">Имя</label>
							<input type="text" name="name" class="input__input" placeholder="Иван">
						</div>

						<div class="input">
							<label class="input__label">Телефон</label>
							<input type="tel" name="phone" class="input__input" placeholder="+7 (___) ___-__-__">
						</div>

						<div class="input">
							<label class="input__label">Дополнительный комментарий</label>
							<textarea name="comment" class="input__input cta__textarea"></textarea>
						</div>

						<div class="cta__checkboxes">
							<label class="checkbox">
								<input type="checkbox" name="need_measure" class="checkbox__input">
								<span class="checkbox__text">Нужен замер</span>
							</label>
							<label class="checkbox">
								<input type="checkbox" name="telegram_pref" class="checkbox__input">
								<span class="checkbox__text">Удобно в Telegram</span>
							</label>
						</div>

						<button type="submit" class="cta__button button button_primary">Отправить заявку</button>

						<label class="checkbox cta__privacy">
							<input type="checkbox" name="privacy" class="checkbox__input" required>
							<span class="checkbox__text">Соглашаюсь с <a href="#" class="js-open-privacy">Политикой конфиденциальности</a></span>
						</label>
					</form>
				</div>
			</div>
		</section>
	</main>
	<footer class="footer" aria-label="Подвал сайта">
		<div class="container">
			<div class="footer__container">

				<nav class="footer__nav" aria-label="Навигация по сайту">
					<ul class="footer__list">
						<li class="footer__item"><a href="#nets" class="footer__link">Сетки</a></li>
						<li class="footer__item"><a href="#tinting" class="footer__link">Тонировка</a></li>
						<li class="footer__item js-hide-if-no-prices section-hidden"><a href="#prices" class="footer__link">Цены</a></li>
						<li class="footer__item"><a href="#calc" class="footer__link">Калькулятор</a></li>
						<li class="footer__item"><a href="#cases" class="footer__link">Кейсы</a></li>
						<li class="footer__item"><a href="#contacts" class="footer__link">Контакты</a></li>
					</ul>
					<div class="footer__logo">
						<img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/logo.png" alt="РћРєРЅРѕ РўСЋРЅРёРЅРі" class="footer__logo-image">
					</div>
				</nav>

				<div class="footer__socials">
					<a href="#" class="footer__social-link" aria-label="Telegram" data-strapi="footerTelegramUrl">
						<svg width="21" height="18" viewBox="0 0 21 18" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g clip-path="url(#clip0_4004_8570)">
								<path
									d="M21 0.63765L17.6782 17.2506C17.6782 17.2506 17.2134 18.4025 15.9367 17.8501L8.27243 12.0204L8.23689 12.0032C9.27215 11.081 17.3 3.92047 17.6509 3.59589C18.194 3.09321 17.8568 2.79395 17.2262 3.17367L5.36803 10.6443L0.793179 9.11728C0.793179 9.11728 0.0732318 8.86323 0.00397103 8.31082C-0.066201 7.7575 0.816873 7.45824 0.816873 7.45824L19.4671 0.200062C19.4671 0.200062 21 -0.468074 21 0.63765Z"
									fill="#0096D9" />
							</g>
							<defs>
								<clipPath id="clip0_4004_8570">
									<rect width="21" height="18" fill="white" />
								</clipPath>
							</defs>
						</svg>

					</a>
				</div>

				<ul class="footer__contacts" aria-label="Контакты">
					<li class="footer__contact-item">
						<span class="footer__contact-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
								<circle cx="12" cy="10" r="3" />
							</svg></span>
						<span class="footer__contact-text" data-strapi="footerAddress">г. Москва, ул. Никольская, д.29</span>
					</li>
					<li class="footer__contact-item">
						<span class="footer__contact-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<circle cx="12" cy="12" r="10" />
								<polyline points="12 6 12 12 16 14" />
							</svg></span>
						<span class="footer__contact-text" data-strapi="footerSchedule">Ежедневно с 9:00 до 20:00</span>
					</li>
					<li class="footer__contact-item">
						<span class="footer__contact-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
							</svg></span>
						<a href="tel:89870915171" class="footer__contact-text" data-strapi="footerPhoneLink">8&nbsp;(987)&nbsp;091&nbsp;51&nbsp;71</a>
					</li>
					<li class="footer__contact-item">
						<span class="footer__contact-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
								<path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
							</svg></span>
						<a href="https://t.me/tg_id" class="footer__contact-text" data-strapi="footerTelegramUrl">Telegram: @tg_id</a>
					</li>
				</ul>

			</div>
		</div>
	</footer>
</div>
<div id="privacy-modal" class="privacy-modal" aria-hidden="true" role="dialog" aria-labelledby="privacy-modal-title">
	<div class="privacy-modal__box">
		<button type="button" class="privacy-modal__close js-privacy-modal-close" aria-label="Закрыть">×</button>
		<h2 id="privacy-modal-title" class="privacy-modal__title">Политика конфиденциальности и обработки персональных данных</h2>
		<div class="privacy-modal__body">
			<h4>1. Общие положения</h4>
			<p>Настоящая политика обработки персональных данных составлена в соответствии с требованиями Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных» и определяет порядок обработки персональных данных и меры по обеспечению их безопасности, предпринимаемые владельцем сайта (далее — Оператор).</p>
			<p>Политика применяется ко всей информации, которую Оператор может получить о посетителях веб-сайта.</p>
			<h4>2. Основные понятия</h4>
			<p><strong>Персональные данные</strong> — любая информация, относящаяся к определённому или определяемому физическому лицу. <strong>Обработка персональных данных</strong> — любое действие с персональными данными (сбор, запись, систематизация, хранение, использование, передача и т.д.). <strong>Оператор</strong> — владелец сайта, осуществляющий обработку персональных данных.</p>
			<h4>3. Цели обработки</h4>
			<p>Обработка осуществляется в целях связи с пользователем при направлении заявки с сайта (имя, телефон для обратного звонка и расчёта). Правовое основание: согласие субъекта персональных данных. Виды обработки: сбор, запись, систематизация, хранение, использование, передача в рамках исполнения заявки.</p>
			<h4>4. Условия обработки</h4>
			<p>Обработка осуществляется с согласия субъекта персональных данных. Согласие даётся путём проставления отметки в форме на сайте перед отправкой заявки.</p>
			<h4>5. Безопасность и передача данных</h4>
			<p>Оператор обеспечивает сохранность персональных данных. Персональные данные не передаются третьим лицам, за исключением случаев, предусмотренных законодательством РФ или необходимости исполнения заявки.</p>
			<h4>6. Права субъекта персональных данных</h4>
			<p>Субъект имеет право получать информацию об обработке своих данных, требовать уточнения, блокирования или уничтожения данных, отозвать согласие, направив обращение Оператору по контактам, указанным на сайте.</p>
			<h4>7. Заключительные положения</h4>
			<p>Актуальная версия Политики размещена на сайте. Оператор вправе вносить изменения; новая редакция вступает в силу с момента её размещения.</p>
		</div>
	</div>
</div>
<div id="calc-modal" class="calc-modal" aria-hidden="true" role="dialog" aria-label="Калькулятор">
	<div class="calc-modal__box">
		<button type="button" class="calc-modal__close js-calc-modal-close" aria-label="Закрыть">×</button>
		<div class="calc-modal__body js-calc-modal-body"></div>
	</div>
</div>
<div id="case-modal" class="case-modal" aria-hidden="true" role="dialog" aria-labelledby="case-modal-title">
	<div class="case-modal__box">
		<h2 id="case-modal-title" class="case-modal__title"></h2>
		<div class="case-modal__gallery" aria-label="Фотографии кейса">
			<div class="case-modal__main-wrap">
				<button type="button" class="case-modal__arrow case-modal__arrow_prev js-case-modal-prev" aria-label="Предыдущее фото"></button>
				<img class="case-modal__main js-case-modal-main" src="" alt="" width="480" height="300">
				<button type="button" class="case-modal__arrow case-modal__arrow_next js-case-modal-next" aria-label="Следующее фото"></button>
			</div>
			<div class="case-modal__thumbs js-case-modal-thumbs"></div>
		</div>
		<div class="case-modal__stats"></div>
		<div class="case-modal__review-title">Отзыв клиента</div>
		<p class="case-modal__review-text"></p>
		<button type="button" class="case-modal__close js-case-modal-close">Закрыть</button>
	</div>
</div>
<script>
	(function() {
		var modal = document.getElementById('case-modal');
		var titleEl = modal && modal.querySelector('.case-modal__title');
		var statsEl = modal && modal.querySelector('.case-modal__stats');
		var reviewEl = modal && modal.querySelector('.case-modal__review-text');
		var mainImg = modal && modal.querySelector('.js-case-modal-main');
		var thumbsWrap = modal && modal.querySelector('.js-case-modal-thumbs');
		var btnPrev = modal && modal.querySelector('.js-case-modal-prev');
		var btnNext = modal && modal.querySelector('.js-case-modal-next');
		var galleryImages = [];
		var galleryIndex = 0;

		function setGallerySlide(index) {
			if (galleryImages.length === 0) return;
			galleryIndex = (index + galleryImages.length) % galleryImages.length;
			if (mainImg) {
				mainImg.src = galleryImages[galleryIndex].src;
				mainImg.alt = galleryImages[galleryIndex].alt || '';
			}
			if (thumbsWrap) {
				thumbsWrap.querySelectorAll('.case-modal__thumb').forEach(function(th, i) {
					th.classList.toggle('is-active', i === galleryIndex);
				});
			}
			if (btnPrev) btnPrev.disabled = galleryImages.length <= 1;
			if (btnNext) btnNext.disabled = galleryImages.length <= 1;
		}

		function openModal(card) {
			if (!modal || !card) return;
			var title = card.getAttribute('data-case-title') || '';
			var obj = card.getAttribute('data-case-object') || '';
			var district = card.getAttribute('data-case-district') || '';
			var area = card.getAttribute('data-case-area') || '';
			var qty = card.getAttribute('data-case-qty') || '';
			var term = card.getAttribute('data-case-term') || '';
			var review = card.getAttribute('data-case-review') || '';
			if (titleEl) titleEl.textContent = title;
			if (statsEl) statsEl.innerHTML = '<div>Объект: <strong>' + obj + '</strong></div><div>Район: <strong>' + district + '</strong></div><div>Кол-во: <strong>' + qty + '</strong></div><div>Площадь: <strong>' + area + '</strong></div><div>Срок: <strong>' + term + '</strong></div>';
			if (reviewEl) reviewEl.textContent = review;

			// Собираем фото из карточки: «До» первым, «После» вторым
			galleryImages = [];
			var imgBefore = card.querySelector('.case__images [data-strapi-field="caseImageBefore"], .case__images .case__img:nth-child(2)');
			var imgAfter = card.querySelector('.case__images [data-strapi-field="caseImageAfter"], .case__images .case__img:first-child');
			if (imgBefore && imgBefore.src) galleryImages.push({
				src: imgBefore.src,
				alt: imgBefore.alt || ''
			});
			if (imgAfter && imgAfter.src) galleryImages.push({
				src: imgAfter.src,
				alt: imgAfter.alt || ''
			});

			// Превью: одна большая фотка и до 3 превью под ней
			if (thumbsWrap) {
				thumbsWrap.innerHTML = '';
				var thumbsCount = Math.min(galleryImages.length, 3);
				for (var i = 0; i < thumbsCount; i++) {
					var th = document.createElement('button');
					th.type = 'button';
					th.className = 'case-modal__thumb' + (i === 0 ? ' is-active' : '');
					th.setAttribute('aria-label', 'Фото ' + (i + 1));
					var inner = document.createElement('img');
					inner.src = galleryImages[i].src;
					inner.alt = galleryImages[i].alt || '';
					th.appendChild(inner);
					th.dataset.index = i;
					th.addEventListener('click', function() {
						var idx = parseInt(this.dataset.index, 10);
						setGallerySlide(idx);
					});
					thumbsWrap.appendChild(th);
				}
			}

			galleryIndex = 0;
			setGallerySlide(0);
			modal.querySelector('.case-modal__gallery').style.display = galleryImages.length ? 'block' : 'none';

			modal.classList.add('is-open');
			modal.setAttribute('aria-hidden', 'false');
			document.body.style.overflow = 'hidden';
		}

		function closeModal() {
			if (!modal) return;
			modal.classList.remove('is-open');
			modal.setAttribute('aria-hidden', 'true');
			document.body.style.overflow = '';
		}

		if (btnPrev) btnPrev.addEventListener('click', function() {
			setGallerySlide(galleryIndex - 1);
		});
		if (btnNext) btnNext.addEventListener('click', function() {
			setGallerySlide(galleryIndex + 1);
		});

		document.addEventListener('click', function(e) {
			var btn = e.target.closest('.js-case-open');
			if (btn) {
				var card = btn.closest('.case');
				if (card) {
					e.preventDefault();
					openModal(card);
				}
			}
			if (e.target.closest('.js-case-modal-close') || e.target === modal) {
				e.preventDefault();
				closeModal();
			}
		});
		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) closeModal();
		});
	})();
</script>
<script>
	(function() {
		var privacyModal = document.getElementById('privacy-modal');

		function openPrivacyModal() {
			if (privacyModal) {
				privacyModal.classList.add('is-open');
				privacyModal.setAttribute('aria-hidden', 'false');
				document.body.style.overflow = 'hidden';
			}
		}

		function closePrivacyModal() {
			if (privacyModal) {
				privacyModal.classList.remove('is-open');
				privacyModal.setAttribute('aria-hidden', 'true');
				document.body.style.overflow = '';
			}
		}
		document.addEventListener('click', function(e) {
			if (e.target.closest('.js-open-privacy')) {
				e.preventDefault();
				e.stopPropagation();
				openPrivacyModal();
			}
			if (privacyModal && privacyModal.classList.contains('is-open') && (e.target.closest('.js-privacy-modal-close') || e.target === privacyModal)) {
				e.preventDefault();
				closePrivacyModal();
			}
		});
		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape' && privacyModal && privacyModal.classList.contains('is-open')) closePrivacyModal();
		});
	})();
</script>
<script>
	(function() {
		var calcModal = document.getElementById('calc-modal');
		var calcModalBody = calcModal && calcModal.querySelector('.js-calc-modal-body');
		var calcRestoreParent = null;
		var calcRestoreNext = null;

		function openCalcModal() {
			var calcEl = document.getElementById('calc');
			if (!calcModal || !calcModalBody || !calcEl) return;
			calcRestoreParent = calcEl.parentNode;
			calcRestoreNext = calcEl.nextSibling;
			calcModalBody.appendChild(calcEl);
			calcModal.classList.add('is-open');
			calcModal.setAttribute('aria-hidden', 'false');
			document.body.style.overflow = 'hidden';
		}

		function closeCalcModal() {
			var calcEl = document.getElementById('calc');
			if (!calcModal || !calcModalBody || !calcEl) return;
			if (calcRestoreParent) {
				if (calcRestoreNext) calcRestoreParent.insertBefore(calcEl, calcRestoreNext);
				else calcRestoreParent.appendChild(calcEl);
				calcRestoreParent = null;
				calcRestoreNext = null;
			}
			calcModal.classList.remove('is-open');
			calcModal.setAttribute('aria-hidden', 'true');
			document.body.style.overflow = '';
		}

		document.addEventListener('click', function(e) {
			if (e.target.closest('.js-calc-modal-open')) {
				e.preventDefault();
				openCalcModal();
			}
			if (calcModal && calcModal.classList.contains('is-open') && (e.target.closest('.js-calc-modal-close') || e.target === calcModal)) {
				e.preventDefault();
				closeCalcModal();
			}
			// Якорь из шапки/футера: если модалка открыта — закрыть, чтобы калькулятор вернулся на страницу и скролл сработал
			var anchor = e.target.closest('a[href="#calc"]');
			if (anchor && !anchor.classList.contains('js-calc-modal-open') && calcModal && calcModal.classList.contains('is-open')) {
				closeCalcModal();
			}
		});
		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape' && calcModal && calcModal.classList.contains('is-open')) closeCalcModal();
		});
	})();
</script>
<script>
	(function() {
		// Калькулятор: обновление шкалы прогресса и подсветка текущего шага
		var calcWrap = document.querySelector('.calc');
		var progressBar = calcWrap && calcWrap.querySelector('.calc__progress');
		var stepLabels = calcWrap && calcWrap.querySelectorAll('.calc__footer .calc__steps .calc__step');
		var contentSteps = calcWrap && calcWrap.querySelectorAll('.calc .calc-step:not(.calc-step_loader)');
		var totalSteps = contentSteps ? contentSteps.length : 8;

		function updateCalcProgress() {
			if (!calcWrap || !contentSteps.length) return;
			var completed = 0;
			for (var i = 0; i < contentSteps.length; i++) {
				if (contentSteps[i].querySelector('[data-next-step]:checked')) completed++;
				else break;
			}
			var current = completed + 1;
			if (current > totalSteps) current = totalSteps;
			var percent = totalSteps > 0 ? (current / totalSteps) * 100 : 0;
			if (progressBar) progressBar.style.width = percent + '%';
			if (stepLabels && stepLabels.length) {
				var activeIndex = Math.min(current - 1, stepLabels.length - 1);
				for (var j = 0; j < stepLabels.length; j++) {
					stepLabels[j].classList.toggle('calc__step_active', j === activeIndex);
				}
			}
		}

		if (calcWrap) {
			calcWrap.addEventListener('change', function(e) {
				if (e.target.matches('[data-next-step]')) updateCalcProgress();
			});
			calcWrap.addEventListener('input', function(e) {
				if (e.target.matches('[data-next-step]')) updateCalcProgress();
			});
		}
		window.addEventListener('load', updateCalcProgress);
		window.addEventListener('pageshow', updateCalcProgress);
	})();
</script>
<script>
	(function() {
		function initTypesSlider() {
			if (typeof Swiper === 'undefined') return;
			var el = document.getElementById('types-slider');
			if (!el) return;
			if (el.swiper) el.swiper.destroy(true, true);
			new Swiper('#types-slider', {
				loop: true,
				slidesPerView: 'auto',
				spaceBetween: 20,
				grabCursor: true,
				touchRatio: 1,
				simulateTouch: true,
				allowTouchMove: true,
				resistance: false,
				watchSlidesProgress: true,
				breakpoints: {
					640: {
						spaceBetween: 20
					},
					320: {
						spaceBetween: 16
					}
				}
			});
		}

		function initCasesSlider() {
			if (typeof Swiper === 'undefined') return;
			var el = document.querySelector('.cases-slider');
			if (!el) return;
			if (el.swiper) {
				el.swiper.destroy(true, true);
			}
			new Swiper('.cases-slider', {
				loop: true,
				slidesPerView: 'auto',
				spaceBetween: 20,
				grabCursor: true,
				touchRatio: 1,
				allowTouchMove: true,
				resistance: false,
				watchSlidesProgress: true,
				breakpoints: {
					640: {
						spaceBetween: 20
					},
					320: {
						spaceBetween: 16
					}
				}
			});
		}
		window.initCasesSlider = initCasesSlider;
		window.initTypesSlider = initTypesSlider;
		window.addEventListener('load', function() {
			initTypesSlider();
			setTimeout(initCasesSlider, 100);
		});
	})();
</script>
<script>
	(function() {
		var container = document.getElementById('beforeAfterSwipe');
		var beforeEl = document.getElementById('beforeAfterBefore');
		var lineEl = document.getElementById('beforeAfterLine');
		if (!container || !beforeEl || !lineEl) return;
		var beforeImg = beforeEl.querySelector('img');

		function setPos(percent) {
			var p = Math.max(5, Math.min(95, percent));
			beforeEl.style.width = p + '%';
			lineEl.style.left = p + '%';
			if (beforeImg) beforeImg.style.width = (100 / p * 100) + '%';
		}

		function onMove(clientX) {
			var rect = container.getBoundingClientRect();
			var p = ((clientX - rect.left) / rect.width) * 100;
			setPos(p);
		}

		function onUp() {
			document.removeEventListener('mousemove', onMouseMove);
			document.removeEventListener('mouseup', onUp);
			document.removeEventListener('touchmove', onTouchMove, {
				passive: false
			});
			document.removeEventListener('touchend', onTouchEnd);
		}

		function onMouseMove(e) {
			e.preventDefault();
			onMove(e.clientX);
		}

		function onTouchMove(e) {
			e.preventDefault();
			if (e.touches.length) onMove(e.touches[0].clientX);
		}

		function onTouchEnd() {
			onUp();
		}
		lineEl.addEventListener('mousedown', function(e) {
			e.preventDefault();
			onMove(e.clientX);
			document.addEventListener('mousemove', onMouseMove);
			document.addEventListener('mouseup', onUp);
		});
		lineEl.addEventListener('touchstart', function(e) {
			if (e.touches.length) {
				onMove(e.touches[0].clientX);
				document.addEventListener('touchmove', onTouchMove, {
					passive: false
				});
				document.addEventListener('touchend', onTouchEnd);
			}
		}, {
			passive: true
		});
		container.addEventListener('click', function(e) {
			if (e.target === lineEl || lineEl.contains(e.target)) return;
			onMove(e.clientX);
		});
		setPos(50);
	})();
</script>

<script>
	(function() {
		var modal = document.getElementById('case-modal');
		var titleEl = modal && modal.querySelector('.case-modal__title');
		var statsEl = modal && modal.querySelector('.case-modal__stats');
		var reviewEl = modal && modal.querySelector('.case-modal__review-text');
		var mainImg = modal && modal.querySelector('.js-case-modal-main');
		var thumbsWrap = modal && modal.querySelector('.js-case-modal-thumbs');
		var btnPrev = modal && modal.querySelector('.js-case-modal-prev');
		var btnNext = modal && modal.querySelector('.js-case-modal-next');
		var galleryImages = [];
		var galleryIndex = 0;

		function setGallerySlide(index) {
			if (galleryImages.length === 0) return;
			galleryIndex = (index + galleryImages.length) % galleryImages.length;
			if (mainImg) {
				mainImg.src = galleryImages[galleryIndex].src;
				mainImg.alt = galleryImages[galleryIndex].alt || '';
			}
			if (thumbsWrap) {
				thumbsWrap.querySelectorAll('.case-modal__thumb').forEach(function(th, i) {
					th.classList.toggle('is-active', i === galleryIndex);
				});
			}
			if (btnPrev) btnPrev.disabled = galleryImages.length <= 1;
			if (btnNext) btnNext.disabled = galleryImages.length <= 1;
		}

		function openModal(card) {
			if (!modal || !card) return;
			var title = card.getAttribute('data-case-title') || '';
			var obj = card.getAttribute('data-case-object') || '';
			var district = card.getAttribute('data-case-district') || '';
			var area = card.getAttribute('data-case-area') || '';
			var qty = card.getAttribute('data-case-qty') || '';
			var term = card.getAttribute('data-case-term') || '';
			var review = card.getAttribute('data-case-review') || '';
			if (titleEl) titleEl.textContent = title;
			if (statsEl) statsEl.innerHTML = '<div>Объект: <strong>' + obj + '</strong></div><div>Район: <strong>' + district + '</strong></div><div>Кол-во: <strong>' + qty + '</strong></div><div>Площадь: <strong>' + area + '</strong></div><div>Срок: <strong>' + term + '</strong></div>';
			if (reviewEl) reviewEl.textContent = review;

			// Собираем фото из карточки: «До» первым, «После» вторым
			galleryImages = [];
			var imgBefore = card.querySelector('.case__images [data-strapi-field="caseImageBefore"], .case__images .case__img:nth-child(2)');
			var imgAfter = card.querySelector('.case__images [data-strapi-field="caseImageAfter"], .case__images .case__img:first-child');
			if (imgBefore && imgBefore.src) galleryImages.push({
				src: imgBefore.src,
				alt: imgBefore.alt || ''
			});
			if (imgAfter && imgAfter.src) galleryImages.push({
				src: imgAfter.src,
				alt: imgAfter.alt || ''
			});

			// Превью: одна большая фотка и до 3 превью под ней
			if (thumbsWrap) {
				thumbsWrap.innerHTML = '';
				var thumbsCount = Math.min(galleryImages.length, 3);
				for (var i = 0; i < thumbsCount; i++) {
					var th = document.createElement('button');
					th.type = 'button';
					th.className = 'case-modal__thumb' + (i === 0 ? ' is-active' : '');
					th.setAttribute('aria-label', 'Фото ' + (i + 1));
					var inner = document.createElement('img');
					inner.src = galleryImages[i].src;
					inner.alt = galleryImages[i].alt || '';
					th.appendChild(inner);
					th.dataset.index = i;
					th.addEventListener('click', function() {
						var idx = parseInt(this.dataset.index, 10);
						setGallerySlide(idx);
					});
					thumbsWrap.appendChild(th);
				}
			}

			galleryIndex = 0;
			setGallerySlide(0);
			modal.querySelector('.case-modal__gallery').style.display = galleryImages.length ? 'block' : 'none';

			modal.classList.add('is-open');
			modal.setAttribute('aria-hidden', 'false');
			document.body.style.overflow = 'hidden';
		}

		function closeModal() {
			if (!modal) return;
			modal.classList.remove('is-open');
			modal.setAttribute('aria-hidden', 'true');
			document.body.style.overflow = '';
		}

		if (btnPrev) btnPrev.addEventListener('click', function() {
			setGallerySlide(galleryIndex - 1);
		});
		if (btnNext) btnNext.addEventListener('click', function() {
			setGallerySlide(galleryIndex + 1);
		});

		document.addEventListener('click', function(e) {
			var btn = e.target.closest('.js-case-open');
			if (btn) {
				var card = btn.closest('.case');
				if (card) {
					e.preventDefault();
					openModal(card);
				}
			}
			if (e.target.closest('.js-case-modal-close') || e.target === modal) {
				e.preventDefault();
				closeModal();
			}
		});
		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) closeModal();
		});
	})();
</script>

<script>
	(function() {
		var privacyModal = document.getElementById('privacy-modal');

		function openPrivacyModal() {
			if (privacyModal) {
				privacyModal.classList.add('is-open');
				privacyModal.setAttribute('aria-hidden', 'false');
				document.body.style.overflow = 'hidden';
			}
		}

		function closePrivacyModal() {
			if (privacyModal) {
				privacyModal.classList.remove('is-open');
				privacyModal.setAttribute('aria-hidden', 'true');
				document.body.style.overflow = '';
			}
		}
		document.addEventListener('click', function(e) {
			if (e.target.closest('.js-open-privacy')) {
				e.preventDefault();
				e.stopPropagation();
				openPrivacyModal();
			}
			if (privacyModal && privacyModal.classList.contains('is-open') && (e.target.closest('.js-privacy-modal-close') || e.target === privacyModal)) {
				e.preventDefault();
				closePrivacyModal();
			}
		});
		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape' && privacyModal && privacyModal.classList.contains('is-open')) closePrivacyModal();
		});
	})();
</script>

<script>
	(function() {
		var calcModal = document.getElementById('calc-modal');
		var calcModalBody = calcModal && calcModal.querySelector('.js-calc-modal-body');
		var calcRestoreParent = null;
		var calcRestoreNext = null;

		function openCalcModal() {
			var calcEl = document.getElementById('calc');
			if (!calcModal || !calcModalBody || !calcEl) return;
			calcRestoreParent = calcEl.parentNode;
			calcRestoreNext = calcEl.nextSibling;
			calcModalBody.appendChild(calcEl);
			calcModal.classList.add('is-open');
			calcModal.setAttribute('aria-hidden', 'false');
			document.body.style.overflow = 'hidden';
		}

		function closeCalcModal() {
			var calcEl = document.getElementById('calc');
			if (!calcModal || !calcModalBody || !calcEl) return;
			if (calcRestoreParent) {
				if (calcRestoreNext) calcRestoreParent.insertBefore(calcEl, calcRestoreNext);
				else calcRestoreParent.appendChild(calcEl);
				calcRestoreParent = null;
				calcRestoreNext = null;
			}
			calcModal.classList.remove('is-open');
			calcModal.setAttribute('aria-hidden', 'true');
			document.body.style.overflow = '';
		}

		document.addEventListener('click', function(e) {
			if (e.target.closest('.js-calc-modal-open')) {
				e.preventDefault();
				openCalcModal();
			}
			if (calcModal && calcModal.classList.contains('is-open') && (e.target.closest('.js-calc-modal-close') || e.target === calcModal)) {
				e.preventDefault();
				closeCalcModal();
			}
			// Якорь из шапки/футера: если модалка открыта — закрыть, чтобы калькулятор вернулся на страницу и скролл сработал
			var anchor = e.target.closest('a[href="#calc"]');
			if (anchor && !anchor.classList.contains('js-calc-modal-open') && calcModal && calcModal.classList.contains('is-open')) {
				closeCalcModal();
			}
		});
		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape' && calcModal && calcModal.classList.contains('is-open')) closeCalcModal();
		});
	})();
</script>

<script>
	(function() {
		// Калькулятор: обновление шкалы прогресса и подсветка текущего шага
		var calcWrap = document.querySelector('.calc');
		var progressBar = calcWrap && calcWrap.querySelector('.calc__progress');
		var stepLabels = calcWrap && calcWrap.querySelectorAll('.calc__footer .calc__steps .calc__step');
		var contentSteps = calcWrap && calcWrap.querySelectorAll('.calc .calc-step:not(.calc-step_loader)');
		var totalSteps = contentSteps ? contentSteps.length : 8;

		function updateCalcProgress() {
			if (!calcWrap || !contentSteps.length) return;
			var completed = 0;
			for (var i = 0; i < contentSteps.length; i++) {
				if (contentSteps[i].querySelector('[data-next-step]:checked')) completed++;
				else break;
			}
			var current = completed + 1;
			if (current > totalSteps) current = totalSteps;
			var percent = totalSteps > 0 ? (current / totalSteps) * 100 : 0;
			if (progressBar) progressBar.style.width = percent + '%';
			if (stepLabels && stepLabels.length) {
				var activeIndex = Math.min(current - 1, stepLabels.length - 1);
				for (var j = 0; j < stepLabels.length; j++) {
					stepLabels[j].classList.toggle('calc__step_active', j === activeIndex);
				}
			}
		}

		if (calcWrap) {
			calcWrap.addEventListener('change', function(e) {
				if (e.target.matches('[data-next-step]')) updateCalcProgress();
			});
			calcWrap.addEventListener('input', function(e) {
				if (e.target.matches('[data-next-step]')) updateCalcProgress();
			});
		}
		window.addEventListener('load', updateCalcProgress);
		window.addEventListener('pageshow', updateCalcProgress);
	})();
</script>

<script>
	(function() {
		function initTypesSlider() {
			if (typeof Swiper === 'undefined') return;
			var el = document.getElementById('types-slider');
			if (!el) return;
			if (el.swiper) el.swiper.destroy(true, true);
			new Swiper('#types-slider', {
				loop: true,
				slidesPerView: 'auto',
				spaceBetween: 20,
				grabCursor: true,
				touchRatio: 1,
				simulateTouch: true,
				allowTouchMove: true,
				resistance: false,
				watchSlidesProgress: true,
				breakpoints: {
					640: {
						spaceBetween: 20
					},
					320: {
						spaceBetween: 16
					}
				}
			});
		}

		function initCasesSlider() {
			if (typeof Swiper === 'undefined') return;
			var el = document.querySelector('.cases-slider');
			if (!el) return;
			if (el.swiper) {
				el.swiper.destroy(true, true);
			}
			new Swiper('.cases-slider', {
				loop: true,
				slidesPerView: 'auto',
				spaceBetween: 20,
				grabCursor: true,
				touchRatio: 1,
				allowTouchMove: true,
				resistance: false,
				watchSlidesProgress: true,
				breakpoints: {
					640: {
						spaceBetween: 20
					},
					320: {
						spaceBetween: 16
					}
				}
			});
		}
		window.initCasesSlider = initCasesSlider;
		window.initTypesSlider = initTypesSlider;
		window.addEventListener('load', function() {
			initTypesSlider();
			setTimeout(initCasesSlider, 100);
		});
	})();
</script>

<script>
	(function() {
		var container = document.getElementById('beforeAfterSwipe');
		var beforeEl = document.getElementById('beforeAfterBefore');
		var lineEl = document.getElementById('beforeAfterLine');
		if (!container || !beforeEl || !lineEl) return;
		var beforeImg = beforeEl.querySelector('img');

		function setPos(percent) {
			var p = Math.max(5, Math.min(95, percent));
			beforeEl.style.width = p + '%';
			lineEl.style.left = p + '%';
			if (beforeImg) beforeImg.style.width = (100 / p * 100) + '%';
		}

		function onMove(clientX) {
			var rect = container.getBoundingClientRect();
			var p = ((clientX - rect.left) / rect.width) * 100;
			setPos(p);
		}

		function onUp() {
			document.removeEventListener('mousemove', onMouseMove);
			document.removeEventListener('mouseup', onUp);
			document.removeEventListener('touchmove', onTouchMove, {
				passive: false
			});
			document.removeEventListener('touchend', onTouchEnd);
		}

		function onMouseMove(e) {
			e.preventDefault();
			onMove(e.clientX);
		}

		function onTouchMove(e) {
			e.preventDefault();
			if (e.touches.length) onMove(e.touches[0].clientX);
		}

		function onTouchEnd() {
			onUp();
		}
		lineEl.addEventListener('mousedown', function(e) {
			e.preventDefault();
			onMove(e.clientX);
			document.addEventListener('mousemove', onMouseMove);
			document.addEventListener('mouseup', onUp);
		});
		lineEl.addEventListener('touchstart', function(e) {
			if (e.touches.length) {
				onMove(e.touches[0].clientX);
				document.addEventListener('touchmove', onTouchMove, {
					passive: false
				});
				document.addEventListener('touchend', onTouchEnd);
			}
		}, {
			passive: true
		});
		container.addEventListener('click', function(e) {
			if (e.target === lineEl || lineEl.contains(e.target)) return;
			onMove(e.clientX);
		});
		setPos(50);
	})();
</script>

<?php get_footer(); ?>