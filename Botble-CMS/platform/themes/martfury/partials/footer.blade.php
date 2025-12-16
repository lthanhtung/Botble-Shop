 <footer class="ps-footer">
     <div class="ps-container">
         <div class="ps-footer__widgets">
             @if (theme_option('hotline') || theme_option('address') || theme_option('email') || theme_option('social-name-1'))
                 <aside class="widget widget_footer widget_contact-us">
                     <h4 class="widget-title">{{ __('Contact us') }}</h4>
                     <div class="widget_content">
                         @if (theme_option('hotline'))
                             <p>{{ __('Call us 24/7') }}</p>
                             <h3>{{ theme_option('hotline') }}</h3>
                         @endif
                         <p>{{ theme_option('address') }} <br><a
                                 href="mailto:{{ theme_option('email') }}">{{ theme_option('email') }}</a></p>
                         {!! Theme::partial('social-links') !!}
                     </div>
                 </aside>
             @endif
             {!! dynamic_sidebar('footer_sidebar') !!}
         </div>
         @if (Widget::group('bottom_footer_sidebar')->getWidgets())
             <div class="ps-footer__links" id="footer-links">
                 {!! dynamic_sidebar('bottom_footer_sidebar') !!}
             </div>
         @endif
         <div class="ps-footer__copyright">
             <p class="site-copyright">{!! Theme::getSiteCopyright() !!}</p>
             @php $paymentMethods = array_filter(json_decode(theme_option('payment_methods', []), true)); @endphp
             @if ($paymentMethods)
                 <div class="footer-payments">
                     <span class="payment-method-title">{{ __('We Using Safe Payment For') }}:</span>
                     <p class="d-sm-inline-block d-block">
                         @if (theme_option('payment_methods_link'))
                             <a href="{{ url(theme_option('payment_methods_link')) }}" target="_blank">
                         @endif
                         @foreach ($paymentMethods as $method)
                             @if (!empty($method))
                                 <span>
                                     {!! RvMedia::image($method, __('Payment methods')) !!}
                                 </span>
                             @endif
                         @endforeach
                         @if (theme_option('payment_methods_link'))
                             </a>
                         @endif
                     </p>
                 </div>
             @endif
         </div>
     </div>
 </footer>

 @if (is_plugin_active('newsletter') && theme_option('enable_newsletter_popup', 'yes') === 'yes')
     <div data-session-domain="{{ config('session.domain') ?? request()->getHost() }}"></div>
     <div class="ps-popup" id="subscribe"
         data-time="{{ (int) theme_option('newsletter_show_after_seconds', 10) * 1000 }}">
         <div class="ps-popup__content bg--cover"
             data-background="{{ RvMedia::getImageUrl(theme_option('newsletter_image')) }}"
             style="background-size: cover!important;"><a class="ps-popup__close" href="#"><i
                     class="icon-cross"></i></a>
             <form method="post" action="{{ route('public.newsletter.subscribe') }}"
                 class="ps-form--subscribe-popup newsletter-form">
                 @csrf
                 <div class="ps-form__content">
                     <h4>{{ theme_option('newsletter_popup_title') ?: __('Get 25% Discount') }}</h4>
                     <p>{{ theme_option('newsletter_popup_description') ?: __('Subscribe to the mailing list to receive updates on new arrivals, special offers and our promotions.') }}
                     </p>
                     <div class="form-group">
                         <input class="form-control" name="email" type="email"
                             placeholder="{{ __('Email Address') }}" required>
                     </div>

                     {!! apply_filters('form_extra_fields_render', null, \Botble\Contact\Forms\Fronts\ContactForm::class) !!}

                     <div class="form-group">
                         <button class="ps-btn" type="submit">{{ __('Subscribe') }}</button>
                     </div>
                     <div class="ps-checkbox">
                         <input class="form-control" type="checkbox" id="dont_show_again" name="dont_show_again">
                         <label for="dont_show_again">{{ __("Don't show this popup again") }}</label>
                     </div>
                 </div>
             </form>
         </div>
     </div>
 @endif

 {!! Theme::get('bottomFooter') !!}

 <div id="back2top"><i class="icon icon-arrow-up"></i></div>
 <div class="ps-site-overlay"></div>
 @if (is_plugin_active('ecommerce'))
     <div class="ps-search" id="site-search"><a class="ps-btn--close" href="#"></a>
         <div class="ps-search__content">
             <form class="ps-form--primary-search" action="{{ route('public.products') }}"
                 data-ajax-url="{{ route('public.ajax.search-products') }}" method="get">
                 <input class="form-control input-search-product" name="q"
                     value="{{ BaseHelper::stringify(request()->query('q')) }}" type="text" autocomplete="off"
                     placeholder="{{ __('Search for...') }}">
                 <div class="spinner-icon">
                     <i class="fa fa-spin fa-spinner"></i>
                 </div>
                 <button><i class="aroma-magnifying-glass"></i></button>
                 <div class="ps-panel--search-result"></div>
             </form>
         </div>
     </div>
 @endif
 <div class="modal fade" id="product-quickview" tabindex="-1" role="dialog" aria-labelledby="product-quickview"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content"><span class="modal-close" data-dismiss="modal"><i class="icon-cross2"></i></span>
             <article class="ps-product--detail ps-product--fullwidth ps-product--quickview">
             </article>
         </div>
     </div>
 </div>

 <script>
     window.trans = {
         "View All": "{{ __('View All') }}",
         "No reviews!": "{{ __('No reviews!') }}",
     };
 </script>

 {!! Theme::footer() !!}

 @include('packages/theme::toast-notification')

 {{-- Thêm vòa  mới để fix search ở mọi trang        ----> đã tìm ra cách fix. --}}
 <script>
     //  $(document).ready(function() {
     //      if ($('.input-search-product').length) {
     //          $(document).off('keyup.search').on('keyup.search', '.input-search-product', function() {
     //              const k = $(this).val()
     //              const $form = $(this).closest('form')

     //              if (k) {
     //                  clearTimeout(window.searchTimeout)
     //                  $form.find('.spinner-icon').show()
     //                  window.searchTimeout = setTimeout(function() {
     //                      $.ajax({
     //                          type: 'GET',
     //                          url: $form.data('ajax-url'),
     //                          data: $form.serialize(),
     //                          success: res => {
     //                              if (!res.error && res.data !== '') {
     //                                  $form.find('.ps-panel--search-result').html(res
     //                                      .data).addClass('active')
     //                              } else {
     //                                  $form.find('.ps-panel--search-result').html('')
     //                                      .removeClass('active')
     //                              }
     //                              $form.find('.spinner-icon').hide()
     //                              if (typeof Theme.lazyLoadInstance !== 'undefined') {
     //                                  Theme.lazyLoadInstance.update()
     //                              }
     //                          },
     //                          error: () => {
     //                              $form.find('.spinner-icon').hide()
     //                          },
     //                      })
     //                  }, 500)
     //              } else {
     //                  $form.find('.ps-panel--search-result').html('').removeClass('active')
     //              }
     //          })
     //      }
     //  })

     //  //  Thêm để fix icon eye xoay được
     //  $(document).on('click', '.js-quick-view-button', event => {
     //      event.preventDefault(); // <--- bắt buộc
     //      let _self = $(event.currentTarget)
     //      _self.addClass('button-loading')

     //      $.ajax({
     //          url: _self.data('url'), // có thể undefined nếu không có data-url
     //          type: 'GET',
     //          success: res => {
     //              if (!res.error) {
     //                  $('#product-quickview .ps-product--quickview').html(res.data)
     //                  $('#product-quickview').modal('show')
     //              }
     //              _self.removeClass('button-loading')
     //          },
     //          error: () => {
     //              _self.removeClass('button-loading')
     //          },
     //      })
     //  })

     //      //  Thêm để fix icon eye xoay được và load Quick View
     // $(document).on('click', '.js-quick-view-button', event => {
     //     event.preventDefault(); // <--- bắt buộc
     //     let _self = $(event.currentTarget)
     //     _self.addClass('button-loading')

     //     $.ajax({
     //         url: _self.data('url'), // có thể undefined nếu không có data-url
     //         type: 'GET',
     //         success: res => {
     //             if (!res.error) {
     //                 // Thêm content vào modal
     //                 $('#product-quickview .ps-product--quickview').html(res.data)
     //                 $('#product-quickview').modal('show')

     //                 // --- BIND VARIANT SELECTION --- //
     //                 // Lấy variantData render từ Blade trong quick-view
     //                 var variantData = window.variantData || {};

     //                 // 1. Variant theo tên
     //                 $(document).on('click', '#product-quickview .variant-option', function() {
     //                     const $this = $(this);
     //                     $this.addClass('active').siblings().removeClass('active');

     //                     const variantId = $this.data('variant-id');
     //                     const variant = variantData[variantId];
     //                     if (variant) {
     //                         // Cập nhật giá
     //                         $('#product-quickview .ps-product__price span').text(Number(variant.price).toLocaleString() + '₫');
     //                         // Cập nhật trạng thái kho
     //                         if($('#product-quickview .ps-product__stock-status').length){
     //                             $('#product-quickview .ps-product__stock-status').text(variant.stock_status === 'in_stock' ? 'Còn hàng' : 'Hết hàng');
     //                         }
     //                         // Cập nhật thumbnail
     //                         if (variant.thumbnail) {
     //                             $('#product-quickview .ps-product__images .item img').first().attr('src', variant.thumbnail);
     //                         }
     //                         // Cập nhật text hiển thị
     //                         $('#product-quickview #selected-text').text($this.text());
     //                     }
     //                 });

     //                 // 2. Variant theo thuộc tính (swatch)
     //                 // Variant theo thuộc tính (swatch)
     // $(document).on('click', '#product-quickview .attr-option', function() {
     //     const $this = $(this);
     //     const attrName = $this.data('attr');
     //     const attrValue = $this.data('value');

     //     // mark active
     //     $this.addClass('active').siblings(`[data-attr="${attrName}"]`).removeClass('active');

     //     // Lấy tất cả giá trị đã chọn
     //     const selected = {};
     //     $('#product-quickview .attribute-swatch .attr-option.active').each(function() {
     //         selected[$(this).data('attr')] = $(this).data('value');
     //     });

     //     // Cập nhật text hiển thị
     //     $('#product-quickview #selected-text').text(Object.values(selected).join(' / '));

     //     // Chỉ update khi chọn đủ tất cả thuộc tính
     //     const totalAttributes = $('#product-quickview .attribute-swatch .mb-3').length;
     //     if(Object.keys(selected).length < totalAttributes) return;

     //     // Tìm variant khớp
     //     let matchedVariant = null;
     //     $.each(window.variantData || {}, function(id, v) {
     //         let match = true;
     //         $.each(selected, function(attr, val) {
     //             if (!v.attributes[attr] || v.attributes[attr] != val) {
     //                 match = false;
     //                 return false;
     //             }
     //         });
     //         if(match){
     //             matchedVariant = v;
     //             return false; // break loop
     //         }
     //     });

     //     // Cập nhật UI nếu tìm thấy
     //     if(matchedVariant){
     //         $('#product-quickview .ps-product__price span').text(Number(matchedVariant.price).toLocaleString() + '₫');
     //         if($('#product-quickview .ps-product__stock-status').length){
     //             $('#product-quickview .ps-product__stock-status').text(matchedVariant.stock_status === 'in_stock' ? 'Còn hàng' : 'Hết hàng');
     //         }
     //         if(matchedVariant.thumbnail){
     //             $('#product-quickview .ps-product__images .item img').first().attr('src', matchedVariant.thumbnail);
     //         }
     //     }
     // });


     //             }
     //             _self.removeClass('button-loading')
     //         },
     //         error: () => {
     //             _self.removeClass('button-loading')
     //         },
     //     })
     // })



     //  // --- Thêm để fix icon eye xoay được và load Quick View ---
     //  $(document).on('click', '.js-quick-view-button', event => {
     //      event.preventDefault();
     //      let _self = $(event.currentTarget)
     //      _self.addClass('button-loading')

     //      $.ajax({
     //          url: _self.data('url'),
     //          type: 'GET',
     //          success: res => {
     //              if (!res.error) {
     //                  // Thêm content vào modal
     //                  $('#product-quickview .ps-product--quickview').html(res.data)
     //                  $('#product-quickview').modal('show')

     //                  var variantData = window.variantData || {};

     //                  // --- VARIANT THEO TÊN ---
     //                  $(document).on('click', '#product-quickview .variant-option', function() {
     //                      const $this = $(this);
     //                      const variantId = $this.data('variant-id');
     //                      const variant = variantData[variantId];

     //                      if (!variant || variant.stock_status !== 'In Stock' || variant
     //                          .stock <= 0) return;

     //                      $this.addClass('active').siblings().removeClass('active');

     //                      // Update giá, thumbnail, stock
     //                      $('#product-quickview .ps-product__price span').text(Number(variant
     //                          .price).toLocaleString() + '₫');
     //                      if ($('#product-quickview .ps-product__stock-status').length) {
     //                          $('#product-quickview .ps-product__stock-status').text(variant
     //                              .stock_status === 'In Stock' ? 'Còn hàng' : 'Hết hàng');
     //                      }
     //                      if (variant.thumbnail) {
     //                          $('#product-quickview .ps-product__images .item img').first()
     //                              .attr('src', variant.thumbnail);
     //                      }

     //                      $('#product-quickview #selected-text').text($this.text());

     //                      // Disable các variant khác hết hàng
     //                      $('#product-quickview .variant-option').each(function() {
     //                          const id = $(this).data('variant-id');
     //                          if (variantData[id].stock_status !== 'In Stock' ||
     //                              variantData[id].stock <= 0) {
     //                              $(this).addClass('disabled').css({
     //                                  opacity: 0.5,
     //                                  cursor: 'not-allowed'
     //                              });
     //                          } else {
     //                              $(this).removeClass('disabled').css({
     //                                  opacity: 1,
     //                                  cursor: 'pointer'
     //                              });
     //                          }
     //                      });
     //                  });

     //                  // --- VARIANT THEO THUỘC TÍNH (SWATCH) ---
     //                  $(document).on('click', '#product-quickview .attr-option', function() {
     //                      const $this = $(this);
     //                      if ($this.hasClass('disabled')) return;

     //                      const attrName = $this.data('attr');
     //                      $this.addClass('active').siblings(`[data-attr="${attrName}"]`)
     //                          .removeClass('active');

     //                      // Lấy giá trị đã chọn
     //                      const selected = {};
     //                      $('#product-quickview .attribute-swatch .attr-option.active').each(
     //                          function() {
     //                              selected[$(this).data('attr')] = $(this).data('value');
     //                          });

     //                      $('#product-quickview #selected-text').text(Object.values(selected)
     //                          .join(' / '));

     //                      // Disable các option không còn hợp lệ
     //                      $('#product-quickview .attribute-swatch .attr-option').each(
     //                          function() {
     //                              const $option = $(this);
     //                              const attr = $option.data('attr');
     //                              const value = $option.data('value');
     //                              let enabled = false;

     //                              $.each(variantData, function(id, v) {
     //                                  if (v.stock_status !== 'In Stock' || v
     //                                      .stock <= 0) return;

     //                                  let match = true;
     //                                  $.each(selected, function(a, val) {
     //                                      if (a !== attr && v.attributes[
     //                                              a] != val) {
     //                                          match = false;
     //                                          return false;
     //                                      }
     //                                  });

     //                                  if (match && v.attributes[attr] === value) {
     //                                      enabled = true;
     //                                      return false;
     //                                  }
     //                              });

     //                              if (enabled) {
     //                                  $option.removeClass('disabled').css({
     //                                      opacity: 1,
     //                                      cursor: 'pointer'
     //                                  });
     //                              } else {
     //                                  $option.addClass('disabled').removeClass('active')
     //                                      .css({
     //                                          opacity: 0.5,
     //                                          cursor: 'not-allowed'
     //                                      });
     //                              }
     //                          });

     //                      // Cập nhật UI nếu đã chọn đủ
     //                      const totalAttributes = $(
     //                          '#product-quickview .attribute-swatch .mb-3').length;
     //                      if (Object.keys(selected).length === totalAttributes) {
     //                          let matchedVariant = null;
     //                          $.each(variantData, function(id, v) {
     //                              let match = true;
     //                              $.each(selected, function(a, val) {
     //                                  if (v.attributes[a] != val) {
     //                                      match = false;
     //                                      return false;
     //                                  }
     //                              });
     //                              if (match && v.stock_status === 'In Stock' && v
     //                                  .stock > 0) {
     //                                  matchedVariant = v;
     //                                  return false;
     //                              }
     //                          });

     //                          if (matchedVariant) {
     //                              $('#product-quickview .ps-product__price span').text(Number(
     //                                  matchedVariant.price).toLocaleString() + '₫');
     //                              if ($('#product-quickview .ps-product__stock-status')
     //                                  .length) {
     //                                  $('#product-quickview .ps-product__stock-status').text(
     //                                      matchedVariant.stock_status === 'In Stock' ?
     //                                      'Còn hàng' : 'Hết hàng');
     //                              }
     //                              if (matchedVariant.thumbnail) {
     //                                  $('#product-quickview .ps-product__images .item img')
     //                                      .first().attr('src', matchedVariant.thumbnail);
     //                              }
     //                          }
     //                      }
     //                  });

     //              }
     //              _self.removeClass('button-loading')
     //          },
     //          error: () => {
     //              _self.removeClass('button-loading')
     //          },
     //      })
     //  })
 </script>

 </body>

 </html>
