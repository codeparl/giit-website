  <form x-data="scrollFromData()" action="">
        @csrf
        <div class="field">
            <label class="text-2xl heading">Edit Scroll Message</label>
            <div class="ui action input">
                <input x-model="scroll" type="text" name="message" placeholder="Enter your announcement (max 150 chars)" maxlength="150" required>
                <button @click.stop="update($event.target)" type="button" class="ui blue button">Update</button>
            </div>
            <div class="mt-1 text-sm text-gray-500">This message will appear in the website scroll</div>
        </div>
    </form>


<script>

function scrollFromData(){

    return {
        scroll:@js($siteData['marquee']),
        update(button){
            $(button).addClass('loading')
            axios.post('admin/dashboard/dashboard/update-scroll',{
                message:this.scroll
            }).then((res)=>{
                $(button).removeClass('loading')
            })
        }

    }
}

</script>
