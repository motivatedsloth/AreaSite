NAME = area75

CONF = $(wildcard *.conf)
APACHE = $(CONF:%.conf=/etc/httpd/vhosts.d/%.conf)

DOMAIN = $(NAME).org
CERT = /etc/letsencrypt/live/$(DOMAIN)/cert.pem

#javascript
NODE=node_modules

#for creating tags files
TAG_SOURCES=src vendor templates assets
#create list of tags file names
TAGS=$(foreach tg,$(TAG_SOURCES),.tags.$(tg))

VERSION = $(shell git describe --tags --abbrev=0)
BUMP = $(shell git describe --tags --abbrev=0 | awk -F. '{$$NF+=1; print $0}' OFS='.')
GITSTATUS = $(shell git status --porcelain --untracked-files=no)

.PHONY: $(TAG_SOURCES) init dev bump clean refresh tags prod install cert apache pull

#install packages
init: vendor/autoload.php 

vendor/autoload.php: composer.json clear-tag-vendor
	composer install 

# run on dev/staging 
dev: $(NODE) update refresh
	git status

$(NODE): package.json
	yarn install
	touch $(NODE)

update: 
	composer update
	php bin/console doctrine:schema:update --force
	yarn build
	git commit -a -m "composer update"

bump:
ifneq ($(GITSTATUS),)
	$(error "Please commit project before version bump")
endif
	git tag -a $(BUMP) -m version 
	git push
	git push --tags

clean: clear-tag-src clear-tag-vendor clear-tag-app
	rm -Rf $(NODE) vendor

refresh: clear-tag-src clear-tag-vendor clear-tag-app tags

tags: $(TAGS)

.tags.%: 
	ctags --PHP-kinds=cfi -f $@ -R $*

clear-tag-%:
	rm -f .tags.$*

#run on production
prod: install pull 

install: cert apache

cert: $(CERT)

$(CERT):
	certbot certonly -d $(DOMAIN) -d www.$(DOMAIN) --agree-tos

apache: $(APACHE)
	systemctl restart httpd=
/etc/httpd/vhosts.d/%.conf: %.conf
	cp $< $@

# see https://stackoverflow.com/questions/49655467/shell-script-bump-version-automatically-git
pull:
	-git pull
	$(eval VERS=$(shell git describe --tags `git rev-list --tags --max-count=1`))
	git checkout $(VERS)
	composer install -o
	php bin/console doctrine:schema:update --force
	ssh ursaminor "bin/clearcache tsg" 


