$( document ).ready(function() {
    //console.log( "ready!" );
    // change the color of private areas of players
    var arrRedArea = ['0208', '0308', '0408', '0508', '0608', '0708'];
    var arrBlueArea = ['0809', '0810', '0811', '0812', '0813', '0814'];
    var arrYellowArea = ['0908', '1008', '1108', '1208', '1308', '1408'];
    var arrGreenArea = ['0802', '0803', '0804', '0805', '0806', '0807'];

    jQuery.each(arrRedArea, function(index, item) {
        $("#box_" + item).addClass("box-red");
    });

    jQuery.each(arrBlueArea, function(index, item) {
        $("#box_" + item).addClass("box-blue");
    });

    jQuery.each(arrYellowArea, function(index, item) {
        $("#box_" + item).addClass("box-yellow");
    });

    jQuery.each(arrGreenArea, function(index, item) {
        $("#box_" + item).addClass("box-green");
    });

    // make all clickable area disabled
    $("#all-stick-positions").addClass("disabledbutton");
    // refresh the whole game
    $("#refresh").click(function () {
        Swal.fire({
            title: 'End Game?',
            text: 'Are you sure you want to end this game?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, end it!'
        }).then((result) => {
            if(result.isConfirmed) {
            $("#all-stick-positions").addClass("disabledbutton");
            $("#dice").attr("disabled",false);

            $.ajax({ url: "/ludo/ludoProcess.php",
                data: {data: JSON.stringify({action: 'refresh'})},
                type: 'post',
                success: function(result){
                    location.reload();
                }});
            }
        })
    });

    // roll the dice
    $("#dice").click(function(){
        var diceButton = $(this);
        diceButton.addClass('rolling');

        setTimeout(function() {
            diceButton.removeClass('rolling');
        }, 800);

        $.ajax({ url: "/ludo/ludoProcess.php",
                data: {data: JSON.stringify({action: 'diceRoll'})},
                type: 'post',
                success: function(result){
                    $("#all-stick-positions").removeClass("disabledbutton");
                    $("#dice-result").html(result);
                    //$("#dice").attr("disabled",true);
                }});
    });

    // requesting to move a specific piece after roll the dice
    $(".stick_position").click(function(event){
        //$("#dice").attr("disabled",true);
        var dataString = {action: 'move', boxId: event.target.id, currentValue: $(this).html()}; //console.log($('#' + event.target.id).html());
        var existingValue = $(this).html();

        $.ajax({ url: "/ludo/ludoProcess.php",
            data: {data: JSON.stringify(dataString)},
            type: 'post',
            success: function(result){
                $("#all-stick-positions").addClass("disabledbutton");
                //$("#dice").attr("disabled",false);

                var moveResponse = null;
                try {
                    moveResponse = JSON.parse(result);
                } catch (error) {
                    moveResponse = null;
                }

                // if wrong move or request
                if (!moveResponse || !moveResponse.position) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Move',
                        text: result,
                        confirmButtonColor: '#3085d6'
                    });
                    $("#all-stick-positions").removeClass("disabledbutton");

                } else {
                    var resultPosition = moveResponse.position;
                    var capturedPieces = moveResponse.captured || [];

                    // clear captured piece selection slots
                    capturedPieces.forEach(function(pieceId) {
                        var parts = pieceId.split('_');
                        var shorthand = parts[0].charAt(0);
                        $("#position_" + shorthand + "_" + parts[1]).html('');
                    });

                    // changing the place for a piece from current box to new box
                    $('#' + event.target.id).html(resultPosition);
                    var arr = event.target.id.split('_');
                    var move = arr[1] + arr[2];

                    if(existingValue.length > 0){
                        var existingBoxValue = $('#box_' + existingValue).html();
                        if(existingBoxValue.length > 0){ //alert(existingBoxValue); alert(move.toUpperCase());
                            var existingBoxNewValue = existingBoxValue.replace(move.toUpperCase(), '');
                        }
                        $('#box_' + existingValue).html(existingBoxNewValue);
                    }

                    if (resultPosition.length === 4) {
                        var targetBox = $('#box_' + resultPosition);
                        var targetBoxValue = (targetBox.html() || '').trim();
                        var newMover = move.toUpperCase();
                        var isSafeTarget = targetBox.hasClass('box-safe');

                        if (targetBoxValue.length > 0) {
                            var existingTokens = targetBoxValue.split(/[\s,]+/).filter(function(token) {
                                return token.length > 0;
                            });

                            if (isSafeTarget) {
                                targetBox.html(existingTokens.join(', ') + ', ' + newMover);
                            } else {
                                var moverPrefix = move.charAt(0).toUpperCase();
                                existingTokens = existingTokens.filter(function(token) {
                                    return token.charAt(0) === moverPrefix;
                                });
                                targetBox.html(existingTokens.length ? existingTokens.join(' ') + ' ' : '');
                                var updatedValue = targetBox.html();
                                if(updatedValue.length > 0){
                                    updatedValue += ' ';
                                }
                                targetBox.html(updatedValue + newMover);
                            }
                        } else {
                            targetBox.html(newMover);
                        }

                        if(existingValue == resultPosition){
                            $("#all-stick-positions").removeClass("disabledbutton");
                        }
                    }
                }
            }});
    });
});
