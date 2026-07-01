<div class="floating">
    @foreach ($socials->where('sidebar', 1)->take(4) as $social)
        <a href="{{$social->link}}" class="px-1 py-2" target="_blank">
            <img src="{{asset('storage/'.$social->icon)}}">
        </a>
    @endforeach
</div> 

<style>
    .floating {
        display: flex;
        position: fixed;
        width: 55px;
        left: 15px;
        bottom: 75px;
        background:var(--theme-color);
        color: #FFF;
        display: grid;
        align-items: center;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow:2px 2px 3px #99999931;
        z-index: 100;
    }

    .crisp-client .cc-1brb6[data-full-view=true] .cc-1yy0g .cc-1m2mf {
        bottom: 150px !important;
    }


    @media (max-width: 479px) {
        .float {
            right: 13px !important;
        }
    }

    .floating a{
        width: 60px;
        margin: auto
    }
 
</style>