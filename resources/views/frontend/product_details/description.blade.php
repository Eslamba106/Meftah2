
    <!-- Tabs -->
	<div class="single-product-tabs"> 
    <div class="nav nav-tabs">
			<button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#tab_default_1" type="button" role="tab" aria-controls="description" aria-selected="true">{{ translate('Description') }}</button>

        @if ($detailedProduct->video_link != null)
			<button class="nav-link active" id="video-tab" data-bs-toggle="tab" data-bs-target="#tab_default_1" type="button" role="tab" aria-controls="video" aria-selected="true">{{ translate('Video') }}</button>            
        @endif
		
        @if ($detailedProduct->pdf != null)
			<button class="nav-link active" id="download-tab" data-bs-toggle="tab" data-bs-target="#tab_default_1" type="button" role="tab" aria-controls="download" aria-selected="true">{{ translate('Downloads') }}</button>                        
        @endif
    </div>

    <!-- Description -->
    <div class="tab-content pt-0">
        <!-- Description -->
        <div class="tab-pane fade active show" id="tab_default_1">
            <div class="py-5">
                <div class="mw-100 overflow-hidden text-left aiz-editor-data">
                    <?php echo $detailedProduct->getTranslation('description'); ?>
                </div>
            </div>
        </div>

        <!-- Video -->
        <div class="tab-pane fade" id="tab_default_2">
            <div class="py-5">
                <div class="embed-responsive embed-responsive-16by9">
                    @if ($detailedProduct->video_provider == 'youtube' && isset(explode('=', $detailedProduct->video_link)[1]))
                        <iframe class="embed-responsive-item"
                            src="https://www.youtube.com/embed/{{ get_url_params($detailedProduct->video_link, 'v') }}"></iframe>
                    @elseif ($detailedProduct->video_provider == 'dailymotion' && isset(explode('video/', $detailedProduct->video_link)[1]))
                        <iframe class="embed-responsive-item"
                            src="https://www.dailymotion.com/embed/video/{{ explode('video/', $detailedProduct->video_link)[1] }}"></iframe>
                    @elseif ($detailedProduct->video_provider == 'vimeo' && isset(explode('vimeo.com/', $detailedProduct->video_link)[1]))
                        <iframe
                            src="https://player.vimeo.com/video/{{ explode('vimeo.com/', $detailedProduct->video_link)[1] }}"
                            width="500" height="281" frameborder="0" webkitallowfullscreen
                            mozallowfullscreen allowfullscreen></iframe>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Download -->
        <div class="tab-pane fade" id="tab_default_3">
            <div class="py-5 text-center ">
                <a href="{{ uploaded_asset($detailedProduct->pdf) }}"
                    class="btn btn-primary">{{ translate('Download') }}</a>
            </div>
        </div>
    </div>
	</div>
