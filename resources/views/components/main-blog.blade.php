
              <div class="grid-item">
                <div class="card blog-card mb-2"><a class="post-thumb" href="{{ route('blog-detail', $blog->id) }}"><img src="{{ asset('storage/'. $blog->image_path) }}" alt="Post Thumbnail"/></a>
                  <div class="card-body">
                    <h5 class="post-title"><a href="{{ route('blog-detail', $blog->id) }}">{{ $blog->title }}</a></h5>
                    <p class="text-muted" style="text-align: justify; text-align-last: center;"> {!! strip_tags($blog->short_des) !!}</p>
                    @foreach ($blog->tags as $tag)
                    
                    <a class="tag-link" href="#">{{ $tag->title }}</a>
                    @endforeach
                  </div>
                  <div class="card-footer"><a class="post-author" href="{{ route('blog-detail', $blog->id) }}">
                      <div class="post-author-avatar"><img src="{{ asset('assets/images/favicon.png') }}" alt="چنارخیام"/>
                      </div>
                      <div class="post-author-name">چنارخیام</div></a>
                  </div>
                </div>
              </div>