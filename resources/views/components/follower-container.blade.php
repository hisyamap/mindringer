@props(['user'])
<div x-data="{
        following: {{ $user->isFollowedBy(auth()->user())  ? 'true' : 'false'}},
        followersCount: {{ $user->followers()->count() }},
        follow()
        {
            axios.post('/follow/{{ $user->id }}')
                .then(response => {
                    this.following = !this.following;
                    this.followersCount = response.data.followerNumber;
                })
                .catch(error => {
                    console.log(error);
                })
        }
    }"> {{ $slot }}
</div>