import { Controller } from '@hotwired/stimulus';

/*
 * The following line makes this controller "lazy": it won't be downloaded until needed
 * See https://github.com/symfony/stimulus-bridge#lazy-controllers
 */
/* stimulusFetch: 'lazy' */
export default class src extends Controller {
    static targets = ['query', 'results', 'template'];
    static values = {
        url: String
    }

    static term;

    // ...
    search(){
        src.term = this.queryTarget.value;
        this.resultsTarget.replaceChildren();
        if(src.term.length < 2) return;
        fetch(this.urlValue.replace('terms', src.term)).then(
            r=>r.json()
        ).then(
            j=>{
                if(src.term != this.queryTarget.value) return;
                this.resultsTarget.replaceChildren();
                j.forEach(k=>{
                    let l = this.templateTarget.content.firstElementChild.cloneNode(true);
                    l.dataset.value = JSON.stringify(k);
                    this.resultsTarget.append(l);
                });
            }
        );
    }

    connect(){
        this.queryTarget.focus();
    }
}
