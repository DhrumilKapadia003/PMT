<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Terms And Condition</title>
</head>

<body>
    <div class="card" style="margin-left:auto;margin-right:auto;width:70%">

        <div class="container-xl py-4">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div
                        style="background: #ffffff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); overflow: hidden; margin-bottom: 2rem;">
                        <!-- Header -->
                        <div
                            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1.5rem 2rem; color: white;">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                                <h2 style="margin: 0; font-weight: 400; font-size: 1.75rem;text-align:center">{{ $page->page_title }}</h2>
                                {{-- <span
                                    style="background: rgba(255,255,255,0.9); color: #667eea; border-radius: 20px; padding: 0.25rem 0.75rem; font-size: 0.875rem; font-weight: 500;">
                                    {{ $page->page_name }}
                                </span> --}}
                            </div>
                        </div>
    
                        <!-- Content -->
                        <div
                            style="padding: 2rem; background-color: #f8fafc; background-image: url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23e2e8f0%22%20fill-opacity%3D%220.4%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E');">
                            <div style="line-height: 1.7; color: #4a5568; font-size: 1.05rem;">
                                {!! $page->description !!}
                            </div>
    
                            <!-- Last Updated -->
                            <div
                                style="margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; align-items: center;">
                                <svg style="width: 16px; height: 16px; margin-right: 8px; color: #718096;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span style="color: #718096; font-size: 0.875rem;">
                                    Last updated: {{ $page->updated_at->format('F j, Y') }}
                                </span>
                            </div>
                        </div>
    
                        <!-- Footer -->
                        {{-- <div
                            style="padding: 1rem 2rem; background: white; text-align: right; border-top: 1px solid #edf2f7;">
                            <a href="{{ route('admin/pages/index') }}"
                                style="display: inline-flex; align-items: center; background: transparent; color: #667eea; border: 1px solid #667eea; border-radius: 6px; padding: 0.5rem 1.25rem; text-decoration: none; transition: all 0.2s;">
                                <svg style="width: 16px; height: 16px; margin-right: 8px;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                {{ __('Back') }}
                            </a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
