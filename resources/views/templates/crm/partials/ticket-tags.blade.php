@if(auth()->user()?->can('view-ticket_tag') && count($ticket_tags) > 0)
    <div class="card mb-1">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.ticket_tags') }}</h4>
        </div>
        <div class="card-body timeline-card border-grey border-lighten-2 mb-0">
            <div class="form-group row">
                <input type="hidden" name="ticket_id" id="ticket_id" value="{{ $ticket->id }}"/>
                <div class="col-md-12">
                    <select name="tag[]" class="form-control selectpicker @if(!auth()->user()?->can('create-ticket_tag') || $readonly ?? '') disabled @endif" id="ticket_tags" data-live-search="true" data-live-search-placeholder="{{ __('content.ticket_tag') }}" multiple>
                        @foreach($ticket_tags as $ticket_tag_id => $tag_name)
                            <option value="{{$ticket_tag_id}}" @if (in_array($ticket_tag_id, $old_tags)) selected @endif>
                                {{ $tag_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
@endcan
