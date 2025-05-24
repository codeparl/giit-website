@props(['cosumer'=>[],'id'=>''])
<div class="passGene ">
<button id="passGene" class="ui button basic blue">
    Generate password
</button>
<div class="ui popup">
    <div class="header">password</div>
        <div class="ui success message"> </div>
</div>
</div>
<script>

    $(function(){
        $('#passGene').popup({on:'manual'}).on( 'click', async function(){
          axios.get('/new-password').then(function(res){
        // console.log(res.data);
        $('.passGene .ui.success.message').text(res.data.password);
        $('#passGene').popup('show');
          })

        });

    })
</script>
