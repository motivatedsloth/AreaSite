import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        url: String
    }

    initialize() {
        this._onConnect = this._onConnect.bind(this);
    }

    connect() {
        this.element.addEventListener('autocomplete:connect', this._onConnect);
    }

    disconnect() {
        // You should always remove listeners when the controller is disconnected to avoid side-effects
        this.element.removeEventListener('autocomplete:connect', this._onConnect);
    }

    _onConnect(event) {
        event.detail.tomSelect.on('item_add', (t)=>window.location.href = this.urlValue.replace("-1", t));
        console.log("connected to select");
        console.log(this.urlValue);
    }
    // ...
}
