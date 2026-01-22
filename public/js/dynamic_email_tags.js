let $textarea;

function fetchTags() {
    const $tags = $('#tags');
    //add spinner
    $tags.html('<div class="spinner-border" role="status"><span class="sr-only"></span></div>');

    var mail_key_id = $('#mail_key_id').val();

    $.ajax({
        url: "/en/dynamic-email-contents/mail-key-tags/" + mail_key_id,
        success: function (data) {
            $tags.html('');
            // create buttons as chips from data
            data.forEach(function (tag) {
                const tagBtn = document.createElement('button');
                tagBtn.classList.add('tagBtn', 'btn', 'btn-sm', 'btn-outline-dark', 'mr-1');
                tagBtn.setAttribute('type', 'button');
                tagBtn.setAttribute('id', 'tagBtn');
                tagBtn.setAttribute('draggable', 'true');
                tagBtn.setAttribute('data-title', tag.description);
                tagBtn.setAttribute('onclick', 'addTag(' + JSON.stringify(tag) + ')');
                tagBtn.innerHTML = tag.title
                $tags.append(tagBtn);
            });
            $(".tagBtn").tooltip();
        },
        error: function (error) {}
    });
}

function addTag(tag) {
	 $textarea.summernote('insertText', `{ ${tag.tag} }`);
}

$(document).ready(function () {
    $textarea = $('#content');
});
